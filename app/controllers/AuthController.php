<?php
class AuthController {
    private $db;
    private $mailer;
    
    public function __construct($database) {
        $this->db = $database;
        $this->mailer = new Mailer();
    }
    
    public function login($email, $senha, $recaptchaResponse = null) {
        if (empty($email) || empty($senha)) {
            return [
                'success' => false,
                'message' => 'Por favor, preencha todos os campos.'
            ];
        }

        // Verificar reCAPTCHA
        if (!ReCaptcha::verificar($recaptchaResponse)) {
            return [
                'success' => false,
                'message' => 'Por favor, confirme que você não é um robô.'
            ];
        }
        
        try {
            $query = "SELECT id, nome, email, senha, role FROM usuarios WHERE email = :email LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if (password_verify($senha, $usuario['senha'])) {
                    $_SESSION['user_id'] = $usuario['id'];
                    $_SESSION['user_name'] = $usuario['nome'];
                    $_SESSION['user_email'] = $usuario['email'];
                    $_SESSION['user_role'] = $usuario['role'];
                    
                    return [
                        'success' => true,
                        'message' => 'Login realizado com sucesso!'
                    ];
                }
            }
            
            return [
                'success' => false,
                'message' => 'Email ou senha inválidos.'
            ];
            
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro ao realizar login. Tente novamente.'
            ];
        }
    }
    
    public function logout() {
        // Limpar todas as variáveis de sessão
        $_SESSION = array();

        // Se houver um cookie de sessão, solicitar ao navegador para excluí-lo
        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time() - 3600, '/');
        }

        // Destruir a sessão
        session_destroy();
    }
    
    public function recuperarSenha($email) {
        if (empty($email)) {
            return [
                'success' => false,
                'message' => 'Por favor, informe o e-mail.'
            ];
        }
        
        try {
            $query = "SELECT id, nome FROM usuarios WHERE email = :email LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
                $token = bin2hex(random_bytes(32)); // Gera um token seguro
                $expira = date('Y-m-d H:i:s', strtotime('+1 hour')); // Token válido por 1 hora
                
                // Salvar token no banco
                $query = "INSERT INTO recuperacao_senha (usuario_id, token, expira) VALUES (:usuario_id, :token, :expira)";
                $stmt = $this->db->prepare($query);
                $stmt->bindParam(':usuario_id', $usuario['id']);
                $stmt->bindParam(':token', $token);
                $stmt->bindParam(':expira', $expira);
                $stmt->execute();
                
                // Enviar e-mail
                $link = "http://" . $_SERVER['HTTP_HOST'] . "?pagina=recuperar-senha&token=" . $token;
                $mensagem = "Olá {$usuario['nome']},\n\n";
                $mensagem .= "Foi solicitada a recuperação de senha para sua conta.\n";
                $mensagem .= "Para redefinir sua senha, clique no link abaixo:\n\n";
                $mensagem .= $link . "\n\n";
                $mensagem .= "Este link é válido por 1 hora.\n";
                $mensagem .= "Se você não solicitou a recuperação de senha, ignore este e-mail.\n";
                
                $this->mailer->enviarEmail($email, "Recuperação de Senha", $mensagem);
                
                return [
                    'success' => true,
                    'message' => 'Um link de recuperação foi enviado para seu e-mail.'
                ];
            }
            
            return [
                'success' => false,
                'message' => 'E-mail não encontrado em nossa base de dados.'
            ];
            
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro ao processar a solicitação. Tente novamente.'
            ];
        }
    }
    
    public function redefinirSenha($token, $senha, $confirmar_senha) {
        if (empty($token) || empty($senha) || empty($confirmar_senha)) {
            return [
                'success' => false,
                'message' => 'Todos os campos são obrigatórios.'
            ];
        }
        
        if ($senha !== $confirmar_senha) {
            return [
                'success' => false,
                'message' => 'As senhas não conferem.'
            ];
        }
        
        try {
            $query = "SELECT usuario_id FROM recuperacao_senha 
                     WHERE token = :token AND expira > NOW() AND usado = 0 
                     LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':token', $token);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
                $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
                
                // Atualizar senha
                $query = "UPDATE usuarios SET senha = :senha WHERE id = :id";
                $stmt = $this->db->prepare($query);
                $stmt->bindParam(':senha', $senha_hash);
                $stmt->bindParam(':id', $resultado['usuario_id']);
                $stmt->execute();
                
                // Marcar token como usado
                $query = "UPDATE recuperacao_senha SET usado = 1 WHERE token = :token";
                $stmt = $this->db->prepare($query);
                $stmt->bindParam(':token', $token);
                $stmt->execute();
                
                return [
                    'success' => true,
                    'message' => 'Senha redefinida com sucesso!'
                ];
            }
            
            return [
                'success' => false,
                'message' => 'Token inválido ou expirado.'
            ];
            
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro ao redefinir senha. Tente novamente.'
            ];
        }
    }
    
    public function cadastrarExterno($dados) {
        // Validar dados obrigatórios
        $campos_obrigatorios = ['nome', 'cpf', 'email', 'senha', 'confirmar_senha', 'termos'];
        foreach ($campos_obrigatorios as $campo) {
            if (empty($dados[$campo])) {
                return [
                    'success' => false,
                    'message' => 'Todos os campos obrigatórios devem ser preenchidos.'
                ];
            }
        }
        
        // Validar senha
        if ($dados['senha'] !== $dados['confirmar_senha']) {
            return [
                'success' => false,
                'message' => 'As senhas não conferem.'
            ];
        }
        
        // Validar CPF
        if (!$this->validarCPF($dados['cpf'])) {
            return [
                'success' => false,
                'message' => 'CPF inválido.'
            ];
        }
        
        try {
            // Verificar se e-mail já existe
            $query = "SELECT id FROM usuarios WHERE email = :email LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':email', $dados['email']);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                return [
                    'success' => false,
                    'message' => 'Este e-mail já está cadastrado.'
                ];
            }
            
            // Verificar se CPF já existe
            $query = "SELECT id FROM usuarios WHERE cpf = :cpf LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':cpf', $dados['cpf']);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                return [
                    'success' => false,
                    'message' => 'Este CPF já está cadastrado.'
                ];
            }
            
            // Criar usuário
            $senha_hash = password_hash($dados['senha'], PASSWORD_DEFAULT);
            $role = 'cidadao'; // Papel padrão para usuário externo
            
            $query = "INSERT INTO usuarios (nome, cpf, email, senha, telefone, role, 
                                         cep, logradouro, numero, complemento, bairro, cidade, estado) 
                     VALUES (:nome, :cpf, :email, :senha, :telefone, :role,
                            :cep, :logradouro, :numero, :complemento, :bairro, :cidade, :estado)";
            
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':nome', $dados['nome']);
            $stmt->bindParam(':cpf', $dados['cpf']);
            $stmt->bindParam(':email', $dados['email']);
            $stmt->bindParam(':senha', $senha_hash);
            $stmt->bindParam(':telefone', $dados['telefone']);
            $stmt->bindParam(':role', $role);
            $stmt->bindParam(':cep', $dados['cep']);
            $stmt->bindParam(':logradouro', $dados['logradouro']);
            $stmt->bindParam(':numero', $dados['numero']);
            $stmt->bindParam(':complemento', $dados['complemento']);
            $stmt->bindParam(':bairro', $dados['bairro']);
            $stmt->bindParam(':cidade', $dados['cidade']);
            $stmt->bindParam(':estado', $dados['estado']);
            
            $stmt->execute();
            
            return [
                'success' => true,
                'message' => 'Cadastro realizado com sucesso!'
            ];
            
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro ao realizar cadastro. Tente novamente.'
            ];
        }
    }
    
    public function cadastrarInterno($dados) {
        // Validar dados obrigatórios
        $campos_obrigatorios = ['matricula', 'nome', 'cpf', 'email', 'senha', 'confirmar_senha', 'termos'];
        foreach ($campos_obrigatorios as $campo) {
            if (empty($dados[$campo])) {
                return [
                    'success' => false,
                    'message' => 'Todos os campos obrigatórios devem ser preenchidos.'
                ];
            }
        }
        
        // Validar senha
        if ($dados['senha'] !== $dados['confirmar_senha']) {
            return [
                'success' => false,
                'message' => 'As senhas não conferem.'
            ];
        }
        
        // Validar CPF
        if (!$this->validarCPF($dados['cpf'])) {
            return [
                'success' => false,
                'message' => 'CPF inválido.'
            ];
        }
        
        try {
            // Verificar se matrícula já existe
            $query = "SELECT id FROM usuarios WHERE matricula = :matricula LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':matricula', $dados['matricula']);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                return [
                    'success' => false,
                    'message' => 'Esta matrícula já está cadastrada.'
                ];
            }
            
            // Verificar se e-mail já existe
            $query = "SELECT id FROM usuarios WHERE email = :email LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':email', $dados['email']);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                return [
                    'success' => false,
                    'message' => 'Este e-mail já está cadastrado.'
                ];
            }
            
            // Verificar se CPF já existe
            $query = "SELECT id FROM usuarios WHERE cpf = :cpf LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':cpf', $dados['cpf']);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                return [
                    'success' => false,
                    'message' => 'Este CPF já está cadastrado.'
                ];
            }
            
            // Criar usuário
            $senha_hash = password_hash($dados['senha'], PASSWORD_DEFAULT);
            $role = 'servidor'; // Papel padrão para usuário interno
            
            $query = "INSERT INTO usuarios (matricula, nome, cpf, email, senha, telefone, role, 
                                         setor, cargo, funcao) 
                     VALUES (:matricula, :nome, :cpf, :email, :senha, :telefone, :role,
                            :setor, :cargo, :funcao)";
            
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':matricula', $dados['matricula']);
            $stmt->bindParam(':nome', $dados['nome']);
            $stmt->bindParam(':cpf', $dados['cpf']);
            $stmt->bindParam(':email', $dados['email']);
            $stmt->bindParam(':senha', $senha_hash);
            $stmt->bindParam(':telefone', $dados['telefone']);
            $stmt->bindParam(':role', $role);
            $stmt->bindParam(':setor', $dados['setor']);
            $stmt->bindParam(':cargo', $dados['cargo']);
            $stmt->bindParam(':funcao', $dados['funcao']);
            
            $stmt->execute();
            
            return [
                'success' => true,
                'message' => 'Cadastro realizado com sucesso! Aguarde a aprovação do administrador.'
            ];
            
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro ao realizar cadastro. Tente novamente.'
            ];
        }
    }
    
    private function validarCPF($cpf) {
        // Remove caracteres não numéricos
        $cpf = preg_replace('/[^0-9]/', '', $cpf);
        
        // Verifica se tem 11 dígitos
        if (strlen($cpf) != 11) {
            return false;
        }
        
        // Verifica se todos os dígitos são iguais
        if (preg_match('/^(\d)\1+$/', $cpf)) {
            return false;
        }
        
        // Calcula os dígitos verificadores
        for ($t = 9; $t < 11; $t++) {
            for ($d = 0, $c = 0; $c < $t; $c++) {
                $d += $cpf[$c] * (($t + 1) - $c);
            }
            $d = ((10 * $d) % 11) % 10;
            if ($cpf[$c] != $d) {
                return false;
            }
        }
        
        return true;
    }

    public function getDadosUsuario($id) {
        try {
            $query = "SELECT * FROM usuarios WHERE id = :id LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                return $stmt->fetch(PDO::FETCH_ASSOC);
            }
            
            return null;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return null;
        }
    }

    public function atualizarPerfil($id, $dados) {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] != $id) {
            return [
                'success' => false,
                'message' => 'Acesso negado.'
            ];
        }

        try {
            // Verificar se o email já existe para outro usuário
            if (isset($dados['email'])) {
                $query = "SELECT id FROM usuarios WHERE email = :email AND id != :id LIMIT 1";
                $stmt = $this->db->prepare($query);
                $stmt->bindParam(':email', $dados['email']);
                $stmt->bindParam(':id', $id);
                $stmt->execute();
                
                if ($stmt->rowCount() > 0) {
                    return [
                        'success' => false,
                        'message' => 'Este e-mail já está cadastrado para outro usuário.'
                    ];
                }
            }

            // Se houver alteração de senha
            if (!empty($dados['senha_atual']) && !empty($dados['nova_senha'])) {
                // Verificar senha atual
                $query = "SELECT senha FROM usuarios WHERE id = :id LIMIT 1";
                $stmt = $this->db->prepare($query);
                $stmt->bindParam(':id', $id);
                $stmt->execute();
                $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!password_verify($dados['senha_atual'], $usuario['senha'])) {
                    return [
                        'success' => false,
                        'message' => 'Senha atual incorreta.'
                    ];
                }

                if ($dados['nova_senha'] !== $dados['confirmar_senha']) {
                    return [
                        'success' => false,
                        'message' => 'As senhas não conferem.'
                    ];
                }

                $dados['senha'] = password_hash($dados['nova_senha'], PASSWORD_DEFAULT);
            }

            // Construir query de atualização dinamicamente
            $campos = [];
            $valores = [];
            $campos_permitidos = [
                'nome', 'email', 'telefone', 'cep', 'logradouro', 'numero',
                'complemento', 'bairro', 'cidade', 'estado', 'senha'
            ];

            foreach ($campos_permitidos as $campo) {
                if (isset($dados[$campo]) && !empty($dados[$campo])) {
                    $campos[] = "$campo = :$campo";
                    $valores[$campo] = $dados[$campo];
                }
            }

            if (empty($campos)) {
                return [
                    'success' => false,
                    'message' => 'Nenhum dado para atualizar.'
                ];
            }

            $query = "UPDATE usuarios SET " . implode(', ', $campos) . " WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $id);
            
            foreach ($valores as $campo => $valor) {
                $stmt->bindParam(':' . $campo, $valores[$campo]);
            }
            
            $stmt->execute();

            if (isset($dados['nome'])) {
                $_SESSION['user_name'] = $dados['nome'];
            }
            if (isset($dados['email'])) {
                $_SESSION['user_email'] = $dados['email'];
            }

            return [
                'success' => true,
                'message' => 'Perfil atualizado com sucesso!'
            ];

        } catch (PDOException $e) {
            error_log($e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro ao atualizar perfil. Tente novamente.'
            ];
        }
    }
}
?>
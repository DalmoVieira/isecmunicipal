<?php
class AuthController {
    private $db;
    
    public function __construct($database) {
        $this->db = $database->getConnection();
    }
    
    public function login($email, $senha) {
        if (empty($email) || empty($senha)) {
            return [
                'success' => false,
                'message' => 'Por favor, preencha todos os campos.'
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
        session_destroy();
    }
}
?>
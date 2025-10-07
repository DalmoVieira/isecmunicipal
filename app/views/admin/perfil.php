<?php
if (!isset($_SESSION['user_id'])) {
    header('Location: ?pagina=admin-login');
    exit;
}

// Buscar dados do usuário
$auth = new AuthController($db);
$usuario = $auth->getDadosUsuario($_SESSION['user_id']);
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Editar Perfil</h4>
                </div>
                <div class="card-body">
                    <?php if (isset($erro)): ?>
                        <div class="alert alert-danger"><?php echo $erro; ?></div>
                    <?php endif; ?>
                    
                    <?php if (isset($sucesso)): ?>
                        <div class="alert alert-success"><?php echo $sucesso; ?></div>
                    <?php endif; ?>

                    <form action="?pagina=perfil-salvar" method="POST">
                        <div class="mb-3">
                            <label for="nome" class="form-label">Nome Completo</label>
                            <input type="text" class="form-control" id="nome" name="nome" value="<?php echo htmlspecialchars($usuario['nome']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">E-mail</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($usuario['email']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="telefone" class="form-label">Telefone</label>
                            <input type="tel" class="form-control" id="telefone" name="telefone" value="<?php echo htmlspecialchars($usuario['telefone'] ?? ''); ?>">
                        </div>

                        <?php if ($usuario['role'] === 'cidadao'): ?>
                            <div class="mb-3">
                                <label for="cep" class="form-label">CEP</label>
                                <input type="text" class="form-control" id="cep" name="cep" value="<?php echo htmlspecialchars($usuario['cep'] ?? ''); ?>">
                            </div>

                            <div class="mb-3">
                                <label for="logradouro" class="form-label">Logradouro</label>
                                <input type="text" class="form-control" id="logradouro" name="logradouro" value="<?php echo htmlspecialchars($usuario['logradouro'] ?? ''); ?>">
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="numero" class="form-label">Número</label>
                                    <input type="text" class="form-control" id="numero" name="numero" value="<?php echo htmlspecialchars($usuario['numero'] ?? ''); ?>">
                                </div>

                                <div class="col-md-8 mb-3">
                                    <label for="complemento" class="form-label">Complemento</label>
                                    <input type="text" class="form-control" id="complemento" name="complemento" value="<?php echo htmlspecialchars($usuario['complemento'] ?? ''); ?>">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="bairro" class="form-label">Bairro</label>
                                    <input type="text" class="form-control" id="bairro" name="bairro" value="<?php echo htmlspecialchars($usuario['bairro'] ?? ''); ?>">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="cidade" class="form-label">Cidade</label>
                                    <input type="text" class="form-control" id="cidade" name="cidade" value="<?php echo htmlspecialchars($usuario['cidade'] ?? ''); ?>">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="estado" class="form-label">Estado</label>
                                    <input type="text" class="form-control" id="estado" name="estado" value="<?php echo htmlspecialchars($usuario['estado'] ?? ''); ?>">
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="mb-3">
                            <label for="senha_atual" class="form-label">Senha Atual (deixe em branco se não quiser alterar)</label>
                            <input type="password" class="form-control" id="senha_atual" name="senha_atual">
                        </div>

                        <div class="mb-3">
                            <label for="nova_senha" class="form-label">Nova Senha (deixe em branco se não quiser alterar)</label>
                            <input type="password" class="form-control" id="nova_senha" name="nova_senha">
                        </div>

                        <div class="mb-3">
                            <label for="confirmar_senha" class="form-label">Confirmar Nova Senha</label>
                            <input type="password" class="form-control" id="confirmar_senha" name="confirmar_senha">
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Adiciona máscara para o CEP
document.getElementById('cep').addEventListener('input', function (e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length > 8) value = value.substr(0, 8);
    if (value.length > 5) {
        value = value.substr(0, 5) + '-' + value.substr(5);
    }
    e.target.value = value;
});

// Adiciona máscara para o telefone
document.getElementById('telefone').addEventListener('input', function (e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length > 11) value = value.substr(0, 11);
    if (value.length > 7) {
        value = '(' + value.substr(0, 2) + ') ' + value.substr(2, 5) + '-' + value.substr(7);
    } else if (value.length > 2) {
        value = '(' + value.substr(0, 2) + ') ' + value.substr(2);
    } else if (value.length > 0) {
        value = '(' + value;
    }
    e.target.value = value;
});

// Busca endereço pelo CEP
document.getElementById('cep').addEventListener('blur', function(e) {
    const cep = e.target.value.replace(/\D/g, '');
    if (cep.length === 8) {
        fetch(`https://viacep.com.br/ws/${cep}/json/`)
            .then(response => response.json())
            .then(data => {
                if (!data.erro) {
                    document.getElementById('logradouro').value = data.logradouro;
                    document.getElementById('bairro').value = data.bairro;
                    document.getElementById('cidade').value = data.localidade;
                    document.getElementById('estado').value = data.uf;
                }
            });
    }
});
</script>
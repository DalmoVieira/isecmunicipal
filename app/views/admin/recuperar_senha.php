<?php
// Verificar se é uma solicitação de redefinição
$token = $_GET['token'] ?? null;
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-center">Recuperar Senha</h3>
                </div>
                <div class="card-body">
                    <?php if (isset($erro)): ?>
                        <div class="alert alert-danger">
                            <?php echo $erro; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (isset($sucesso)): ?>
                        <div class="alert alert-success">
                            <?php echo $sucesso; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($token): ?>
                        <!-- Formulário para definir nova senha -->
                        <form method="POST" action="?pagina=redefinir-senha-processar">
                            <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                            
                            <div class="mb-3">
                                <label for="senha" class="form-label">Nova Senha</label>
                                <input type="password" class="form-control" id="senha" name="senha" required minlength="6">
                            </div>
                            
                            <div class="mb-3">
                                <label for="confirmar_senha" class="form-label">Confirmar Nova Senha</label>
                                <input type="password" class="form-control" id="confirmar_senha" name="confirmar_senha" required minlength="6">
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">Redefinir Senha</button>
                                <a href="?pagina=admin-login" class="btn btn-secondary">Voltar ao Login</a>
                            </div>
                        </form>
                    <?php else: ?>
                        <!-- Formulário para solicitar recuperação -->
                        <form method="POST" action="?pagina=recuperar-senha-processar">
                            <div class="mb-3">
                                <label for="email" class="form-label">E-mail</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                                <div class="form-text">
                                    Enviaremos um link para recuperação da senha no seu e-mail.
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">Enviar Link de Recuperação</button>
                                <a href="?pagina=admin-login" class="btn btn-secondary">Voltar ao Login</a>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
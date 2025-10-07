<!DOCTYPE html>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-center">Login</h3>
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
                    
                    <form method="POST" action="?pagina=admin-login-processar" id="loginForm">
                        <div class="mb-3">
                            <label for="email" class="form-label">E-mail</label>
                            <input type="email" class="form-control" id="email" name="email" required autocomplete="off" value="">
                        </div>
                        
                        <div class="mb-3">
                            <label for="senha" class="form-label">Senha</label>
                            <input type="password" class="form-control" id="senha" name="senha" required autocomplete="off" value="">
                        </div>

                        <!-- Google reCAPTCHA -->
                        <div class="mb-3 d-flex justify-content-center">
                            <div class="g-recaptcha" data-sitekey="<?php echo ReCaptcha::SITE_KEY; ?>"></div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Entrar</button>
                        </div>
                    </form>

                    <!-- Adicionar script para validação do reCAPTCHA -->
                    <script>
                        document.getElementById('loginForm').addEventListener('submit', function(e) {
                            var response = grecaptcha.getResponse();
                            if (!response) {
                                e.preventDefault();
                                alert('Por favor, confirme que você não é um robô.');
                            }
                        });
                    </script>

                    <hr class="my-4">
                    
                    <div class="text-center">
                        <a href="?pagina=recuperar-senha" class="text-decoration-none">Esqueceu sua senha?</a>
                        <br><br>
                        <p class="mb-0">Não tem uma conta?</p>
                        <div class="btn-group mt-2" role="group">
                            <a href="?pagina=cadastro-externo" class="btn btn-outline-primary">Cadastro Cidadão</a>
                            <a href="?pagina=cadastro-interno" class="btn btn-outline-secondary">Cadastro Servidor</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
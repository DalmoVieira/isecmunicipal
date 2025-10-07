<?php
$database = new Database();
$db = $database->getConnection();
$pedidoController = new PedidoController($db);
?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <h2>📝 Novo Pedido de Informação</h2>
        <p class="lead">Solicite informações de forma transparente conforme a Lei de Acesso à Informação</p>
        
        <?php if (isset($erro)): ?>
            <div class="alert alert-danger"><?php echo $erro; ?></div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Formulário de Solicitação</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="?pagina=processar-pedido">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nome Completo *</label>
                                <input type="text" class="form-control" name="nome" 
                                       value="<?php echo $_POST['nome'] ?? ''; ?>" 
                                       placeholder="Seu nome completo" required>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">E-mail *</label>
                                <input type="email" class="form-control" name="email" 
                                       value="<?php echo $_POST['email'] ?? ''; ?>" 
                                       placeholder="seu.email@exemplo.com" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">CPF (Opcional)</label>
                                <input type="text" class="form-control" name="cpf" 
                                       value="<?php echo $_POST['cpf'] ?? ''; ?>" 
                                       placeholder="000.000.000-00"
                                       oninput="formatarCPF(this)">
                                <div class="form-text">Informe apenas se desejar identificação formal</div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Telefone (Opcional)</label>
                                <input type="tel" class="form-control" name="telefone" 
                                       value="<?php echo $_POST['telefone'] ?? ''; ?>" 
                                       placeholder="(00) 00000-0000">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Descrição do Pedido *</label>
                        <textarea class="form-control" name="descricao" rows="6" 
                                  placeholder="Descreva detalhadamente a informação que deseja obter. Seja específico para facilitar o atendimento..." 
                                  required><?php echo $_POST['descricao'] ?? ''; ?></textarea>
                        <div class="form-text">
                            💡 <strong>Dica:</strong> Quanto mais específica sua solicitação, mais rápida será a resposta.
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Tipo de Informação</label>
                        <select class="form-select" name="tipo_informacao">
                            <option value="dados_gerais">Dados Gerais e Estatísticas</option>
                            <option value="documentos">Documentos e Relatórios</option>
                            <option value="contratos">Contratos e Convênios</option>
                            <option value="licitacoes">Licitações e Editais</option>
                            <option value="pessoal">Dados de Pessoal</option>
                            <option value="financeiro">Dados Financeiros</option>
                            <option value="outros">Outros</option>
                        </select>
                    </div>
                    
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="lgpd" name="lgpd" required>
                        <label class="form-check-label" for="lgpd">
                            Concordo com o tratamento dos meus dados pessoais conforme a 
                            <a href="#" target="_blank">Lei Geral de Proteção de Dados (LGPD)</a>
                        </label>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="?pagina=home" class="btn btn-secondary me-md-2">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Enviar Pedido</button>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-body">
                <h6>ℹ️ Informações sobre a LAI</h6>
                <ul class="mb-0">
                    <li><strong>Prazo de resposta:</strong> 20 dias, prorrogável por mais 10</li>
                    <li><strong>Sigilo:</strong> Seus dados estão protegidos pela LGPD</li>
                    <li><strong>Gratuito:</strong> O serviço é totalmente gratuito</li>
                    <li><strong>Recursos:</strong> Caso não fique satisfeito, você pode interpor recursos</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
function formatarCPF(campo) {
    let cpf = campo.value.replace(/\D/g, '');
    cpf = cpf.replace(/(\d{3})(\d)/, '$1.$2');
    cpf = cpf.replace(/(\d{3})(\d)/, '$1.$2');
    cpf = cpf.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
    campo.value = cpf;
}
</script>
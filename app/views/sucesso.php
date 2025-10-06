<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-success">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0">✅ Pedido Registrado com Sucesso!</h4>
            </div>
            <div class="card-body text-center">
                <div class="mb-4">
                    <i class="fas fa-check-circle fa-5x text-success mb-3"></i>
                    <h3>Protocolo: <strong><?php echo $resultado['protocolo']; ?></strong></h3>
                </div>
                
                <div class="alert alert-info">
                    <h5>📋 Informações Importantes:</h5>
                    <ul class="list-unstyled">
                        <li>✅ <strong>Guarde este protocolo</strong> para acompanhamento</li>
                        <li>📧 <strong>Você receberá um email</strong> de confirmação</li>
                        <li>⏱️ <strong>Prazo para resposta:</strong> 20 dias úteis</li>
                        <li>🔍 <strong>Acompanhe seu pedido</strong> a qualquer momento</li>
                    </ul>
                </div>
                
                <div class="row mt-4">
                    <div class="col-md-6 mb-2">
                        <a href="?pagina=novo-pedido" class="btn btn-primary w-100">
                            📝 Novo Pedido
                        </a>
                    </div>
                    <div class="col-md-6 mb-2">
                        <a href="?pagina=acompanhar" class="btn btn-outline-primary w-100">
                            🔍 Acompanhar
                        </a>
                    </div>
                </div>
                
                <div class="mt-4 p-3 bg-light rounded">
                    <small class="text-muted">
                        <strong>Dica:</strong> Anote o protocolo em local seguro. Você precisará dele para 
                        acompanhar o andamento do seu pedido e interpor recursos se necessário.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
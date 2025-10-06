<div class="row">
    <div class="col-md-8 mx-auto">
        <h2>📝 Novo Pedido de Informação</h2>
        
        <div class="card">
            <div class="card-body">
                <form method="POST" action="?pagina=home">
                    <div class="mb-3">
                        <label class="form-label">Nome Completo *</label>
                        <input type="text" class="form-control" name="nome" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">E-mail *</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Descrição do Pedido *</label>
                        <textarea class="form-control" name="descricao" rows="5" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Enviar Pedido</button>
                    <a href="?pagina=home" class="btn btn-secondary">Voltar</a>
                </form>
            </div>
        </div>
    </div>
</div>
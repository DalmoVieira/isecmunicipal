<div class="row justify-content-center">
    <div class="col-md-6">
        <h2>🔍 Acompanhar Pedido</h2>
        
        <div class="card">
            <div class="card-body">
                <form method="GET" action="?">
                    <input type="hidden" name="pagina" value="home">
                    
                    <div class="mb-3">
                        <label class="form-label">Número do Protocolo</label>
                        <input type="text" class="form-control" name="protocolo" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Consultar</button>
                    <a href="?pagina=home" class="btn btn-secondary">Voltar</a>
                </form>
            </div>
        </div>
    </div>
</div>
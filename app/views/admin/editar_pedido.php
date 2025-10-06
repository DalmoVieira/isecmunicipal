<?php
// Proteger rota
AuthMiddleware::proteger();
?>

<div class="container mt-4">
    <h2>Editar Pedido</h2>
    
    <div class="card mt-4">
        <div class="card-body">
            <form method="POST" action="?pagina=admin-editar-pedido-processar">
                <div class="mb-3">
                    <label for="protocolo" class="form-label">Protocolo</label>
                    <input type="text" class="form-control" id="protocolo" readonly>
                </div>
                
                <div class="mb-3">
                    <label for="titulo" class="form-label">Título</label>
                    <input type="text" class="form-control" id="titulo" name="titulo" required>
                </div>
                
                <div class="mb-3">
                    <label for="descricao" class="form-label">Descrição</label>
                    <textarea class="form-control" id="descricao" name="descricao" rows="3" required></textarea>
                </div>
                
                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="pendente">Pendente</option>
                        <option value="em_analise">Em Análise</option>
                        <option value="respondido">Respondido</option>
                        <option value="finalizado">Finalizado</option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                <a href="?pagina=admin-pedidos" class="btn btn-secondary">Voltar</a>
            </form>
        </div>
    </div>
</div>
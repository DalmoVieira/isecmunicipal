<?php
// Proteger rota
AuthMiddleware::proteger();
?>

<div class="container mt-4">
    <h2>Responder Pedido</h2>
    
    <div class="card mt-4">
        <div class="card-body">
            <form method="POST" action="?pagina=admin-responder-pedido-processar" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="protocolo" class="form-label">Protocolo</label>
                    <input type="text" class="form-control" id="protocolo" readonly>
                </div>
                
                <div class="mb-3">
                    <label for="resposta" class="form-label">Resposta</label>
                    <textarea class="form-control" id="resposta" name="resposta" rows="5" required></textarea>
                </div>
                
                <div class="mb-3">
                    <label for="anexos" class="form-label">Anexos (opcional)</label>
                    <input type="file" class="form-control" id="anexos" name="anexos[]" multiple>
                </div>
                
                <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="notificar" name="notificar" checked>
                        <label class="form-check-label" for="notificar">
                            Notificar solicitante por e-mail
                        </label>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">Enviar Resposta</button>
                <a href="?pagina=admin-pedidos" class="btn btn-secondary">Voltar</a>
            </form>
        </div>
    </div>
</div>
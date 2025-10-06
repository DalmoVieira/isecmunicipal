<?php
// Proteger rota
AuthMiddleware::proteger();
?>

<div class="container mt-4">
    <h2>Gerenciar Pedidos</h2>
    
    <div class="card mt-4">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col">
                    <h5 class="mb-0">Lista de Pedidos</h5>
                </div>
                <div class="col-auto">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Buscar por protocolo...">
                        <button class="btn btn-primary" type="button">Buscar</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>Protocolo</th>
                        <th>Título</th>
                        <th>Solicitante</th>
                        <th>Status</th>
                        <th>Data</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="6" class="text-center">Nenhum pedido encontrado</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
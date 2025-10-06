<?php
// Proteger rota
AuthMiddleware::proteger();
?>

<div class="container mt-4">
    <h2>Dashboard Administrativo</h2>
    
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Pedidos Pendentes</h5>
                    <p class="card-text display-4">0</p>
                    <a href="?pagina=admin-pedidos" class="btn btn-primary">Ver Pedidos</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Pedidos Respondidos</h5>
                    <p class="card-text display-4">0</p>
                    <a href="?pagina=admin-pedidos" class="btn btn-primary">Ver Pedidos</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total de Usuários</h5>
                    <p class="card-text display-4">0</p>
                    <a href="?pagina=admin-usuarios" class="btn btn-primary">Ver Usuários</a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>Últimos Pedidos</h5>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Protocolo</th>
                                <th>Título</th>
                                <th>Status</th>
                                <th>Data</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="5" class="text-center">Nenhum pedido encontrado</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
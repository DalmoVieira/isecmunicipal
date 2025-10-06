<?php
// Proteger rota
AuthMiddleware::proteger('admin');
?>

<div class="container mt-4">
    <h2>Relatórios</h2>
    
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Relatório por Período</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="?">
                        <input type="hidden" name="pagina" value="admin-relatorios">
                        
                        <div class="mb-3">
                            <label for="data_inicio" class="form-label">Data Início</label>
                            <input type="date" class="form-control" id="data_inicio" name="data_inicio" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="data_fim" class="form-label">Data Fim</label>
                            <input type="date" class="form-control" id="data_fim" name="data_fim" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Gerar Relatório</button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Estatísticas Gerais</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Total de Pedidos
                            <span class="badge bg-primary rounded-pill">0</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Pedidos Respondidos
                            <span class="badge bg-success rounded-pill">0</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Pedidos Pendentes
                            <span class="badge bg-warning rounded-pill">0</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Tempo Médio de Resposta
                            <span>0 dias</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
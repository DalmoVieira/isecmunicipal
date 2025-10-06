<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">🔍 Acompanhamento de Pedido</h4>
            </div>
            <div class="card-body">
                <h5>Protocolo: <strong><?php echo $pedido['protocolo']; ?></strong></h5>
                
                <div class="row mt-4">
                    <div class="col-md-6">
                        <p><strong>Requerente:</strong> <?php echo $pedido['nome_requerente']; ?></p>
                        <p><strong>Data do Pedido:</strong> <?php echo date('d/m/Y', strtotime($pedido['data_pedido'])); ?></p>
                        <p><strong>Prazo para Resposta:</strong> <?php echo date('d/m/Y', strtotime($pedido['prazo_resposta'])); ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Status:</strong> 
                            <span class="badge bg-<?php 
                                switch($pedido['status']) {
                                    case 'pendente': echo 'warning'; break;
                                    case 'respondido': echo 'success'; break;
                                    case 'negado': echo 'danger'; break;
                                    default: echo 'secondary';
                                }
                            ?>">
                                <?php echo ucfirst($pedido['status']); ?>
                            </span>
                        </p>
                        <p><strong>Unidade Responsável:</strong> <?php echo $pedido['unidade_responsavel']; ?></p>
                    </div>
                </div>
                
                <div class="mb-3">
                    <strong>Descrição do Pedido:</strong>
                    <div class="border p-3 mt-2 rounded">
                        <?php echo nl2br(htmlspecialchars($pedido['descricao_pedido'])); ?>
                    </div>
                </div>
                
                <?php if ($pedido['resposta']): ?>
                <div class="mb-3">
                    <strong>Resposta:</strong>
                    <div class="border p-3 mt-2 rounded bg-light">
                        <?php echo nl2br(htmlspecialchars($pedido['resposta'])); ?>
                    </div>
                    <small class="text-muted">Respondido em: <?php echo date('d/m/Y H:i', strtotime($pedido['data_resposta'])); ?></small>
                </div>
                <?php endif; ?>
                
                <div class="mt-4">
                    <a href="?pagina=acompanhar" class="btn btn-primary">Nova Consulta</a>
                    <a href="?pagina=home" class="btn btn-secondary">Voltar para Home</a>
                </div>
            </div>
        </div>
    </div>
</div>
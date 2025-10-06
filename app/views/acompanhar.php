<?php
$database = new Database();
$db = $database->getConnection();
$pedidoModel = new PedidoModel($db);

$resultado = null;
$erro = null;

// Processar consulta por protocolo
if ($_GET && isset($_GET['protocolo']) && !empty($_GET['protocolo'])) {
    $protocolo = $_GET['protocolo'];
    $resultado = $pedidoModel->buscarPorProtocolo($protocolo);
    
    if (!$resultado) {
        $erro = "Protocolo não encontrado. Verifique o número e tente novamente.";
    }
}

// Processar consulta por email
if ($_GET && isset($_GET['email']) && !empty($_GET['email'])) {
    $email = $_GET['email'];
    $pedidos = $pedidoModel->buscarPorEmail($email);
    
    if (count($pedidos) > 0) {
        $resultado = $pedidos;
    } else {
        $erro = "Nenhum pedido encontrado para este email.";
    }
}
?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <h2>🔍 Acompanhar Pedido</h2>
        <p class="lead">Consulte o andamento dos seus pedidos de informação</p>

        <?php if ($erro): ?>
            <div class="alert alert-danger">
                <h5>❌ Não encontrado</h5>
                <p class="mb-0"><?php echo $erro; ?></p>
            </div>
        <?php endif; ?>

        <!-- Abas de Consulta -->
        <div class="card">
            <div class="card-header">
                <ul class="nav nav-tabs card-header-tabs" id="consultaTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="protocolo-tab" data-bs-toggle="tab" 
                                data-bs-target="#protocolo" type="button" role="tab">
                            🔖 Por Protocolo
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="email-tab" data-bs-toggle="tab" 
                                data-bs-target="#email" type="button" role="tab">
                            📧 Por E-mail
                        </button>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content" id="consultaTabsContent">
                    <!-- Tab Por Protocolo -->
                    <div class="tab-pane fade show active" id="protocolo" role="tabpanel">
                        <form method="GET" action="?">
                            <input type="hidden" name="pagina" value="acompanhar">
                            
                            <div class="mb-3">
                                <label for="protocolo" class="form-label">Número do Protocolo</label>
                                <input type="text" class="form-control" id="protocolo" name="protocolo" 
                                       value="<?php echo $_GET['protocolo'] ?? ''; ?>"
                                       placeholder="Ex: ESIC-<?php echo date('Ymd'); ?>-0001" required>
                                <div class="form-text">
                                    💡 O protocolo foi enviado para seu email após o cadastro do pedido.
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Consultar Protocolo</button>
                        </form>
                    </div>
                    
                    <!-- Tab Por Email -->
                    <div class="tab-pane fade" id="email" role="tabpanel">
                        <form method="GET" action="?">
                            <input type="hidden" name="pagina" value="acompanhar">
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">Seu E-mail</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?php echo $_GET['email'] ?? ''; ?>"
                                       placeholder="seu.email@exemplo.com" required>
                                <div class="form-text">
                                    📋 Você verá todos os pedidos associados a este email.
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Buscar Pedidos</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Resultado da Consulta -->
        <?php if ($resultado): ?>
            <?php if (isset($resultado['protocolo'])): ?>
                <!-- Resultado único (consulta por protocolo) -->
                <div class="card mt-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">✅ Pedido Encontrado</h5>
                    </div>
                    <div class="card-body">
                        <?php echo exibirDetalhesPedido($resultado); ?>
                    </div>
                </div>
            <?php else: ?>
                <!-- Múltiplos resultados (consulta por email) -->
                <div class="card mt-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">📋 Seus Pedidos (<?php echo count($resultado); ?>)</h5>
                    </div>
                    <div class="card-body">
                        <div class="accordion" id="pedidosAccordion">
                            <?php foreach ($resultado as $index => $pedido): ?>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="heading<?php echo $index; ?>">
                                    <button class="accordion-button <?php echo $index > 0 ? 'collapsed' : ''; ?>" 
                                            type="button" data-bs-toggle="collapse" 
                                            data-bs-target="#collapse<?php echo $index; ?>" 
                                            aria-expanded="<?php echo $index === 0 ? 'true' : 'false'; ?>">
                                        <span class="me-3">
                                            <?php echo $pedido['protocolo']; ?>
                                        </span>
                                        <span class="badge bg-<?php echo getBadgeColor($pedido['status']); ?> me-2">
                                            <?php echo ucfirst($pedido['status']); ?>
                                        </span>
                                        <small class="text-muted">
                                            <?php echo date('d/m/Y', strtotime($pedido['data_pedido'])); ?>
                                        </small>
                                    </button>
                                </h2>
                                <div id="collapse<?php echo $index; ?>" 
                                     class="accordion-collapse collapse <?php echo $index === 0 ? 'show' : ''; ?>" 
                                     data-bs-parent="#pedidosAccordion">
                                    <div class="accordion-body">
                                        <?php echo exibirDetalhesPedido($pedido); ?>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <!-- Informações de Ajuda -->
        <div class="card mt-4">
            <div class="card-body">
                <h6>❓ Precisa de Ajuda?</h6>
                <ul class="mb-0">
                    <li>📧 <strong>Esqueceu o protocolo?</strong> Use a consulta por email</li>
                    <li>📞 <strong>Não encontrou seu pedido?</strong> Entre em contato conosco</li>
                    <li>⏰ <strong>Prazo vencido?</strong> Você pode interpor recurso</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php
/**
 * Função para exibir os detalhes de um pedido
 */
function exibirDetalhesPedido($pedido) {
    ob_start();
    ?>
    <div class="row">
        <div class="col-md-6">
            <h6>📋 Informações do Pedido</h6>
            <table class="table table-sm">
                <tr>
                    <td><strong>Protocolo:</strong></td>
                    <td><code><?php echo $pedido['protocolo']; ?></code></td>
                </tr>
                <tr>
                    <td><strong>Status:</strong></td>
                    <td>
                        <span class="badge bg-<?php echo getBadgeColor($pedido['status']); ?>">
                            <?php echo ucfirst($pedido['status']); ?>
                        </span>
                    </td>
                </tr>
                <tr>
                    <td><strong>Data do Pedido:</strong></td>
                    <td><?php echo date('d/m/Y H:i', strtotime($pedido['data_pedido'])); ?></td>
                </tr>
                <tr>
                    <td><strong>Prazo para Resposta:</strong></td>
                    <td>
                        <span class="<?php echo $pedido['prazo_status'] === 'atrasado' ? 'text-danger fw-bold' : ''; ?>">
                            <?php echo date('d/m/Y', strtotime($pedido['prazo_resposta'])); ?>
                        </span>
                        <?php if ($pedido['status'] === 'pendente'): ?>
                            <br>
                            <small class="text-<?php echo getPrazoTextColor($pedido['prazo_status']); ?>">
                                <?php echo getMensagemPrazo($pedido['dias_restantes'], $pedido['prazo_status']); ?>
                            </small>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <td><strong>Unidade Responsável:</strong></td>
                    <td><?php echo $pedido['unidade_responsavel']; ?></td>
                </tr>
            </table>
        </div>
        
        <div class="col-md-6">
            <h6>👤 Informações do Requerente</h6>
            <table class="table table-sm">
                <tr>
                    <td><strong>Nome:</strong></td>
                    <td><?php echo htmlspecialchars($pedido['nome_requerente']); ?></td>
                </tr>
                <tr>
                    <td><strong>E-mail:</strong></td>
                    <td><?php echo htmlspecialchars($pedido['email_requerente']); ?></td>
                </tr>
                <?php if (!empty($pedido['cpf_requerente'])): ?>
                <tr>
                    <td><strong>CPF:</strong></td>
                    <td><?php echo htmlspecialchars($pedido['cpf_requerente']); ?></td>
                </tr>
                <?php endif; ?>
            </table>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-12">
            <h6>📄 Descrição do Pedido</h6>
            <div class="border p-3 bg-light rounded">
                <?php echo nl2br(htmlspecialchars($pedido['descricao_pedido'])); ?>
            </div>
        </div>
    </div>

    <?php if (!empty($pedido['resposta'])): ?>
    <div class="row mt-3">
        <div class="col-12">
            <h6>✅ Resposta</h6>
            <div class="border p-3 bg-success bg-opacity-10 rounded">
                <?php echo nl2br(htmlspecialchars($pedido['resposta'])); ?>
            </div>
            <small class="text-muted">
                Respondido em: <?php echo date('d/m/Y H:i', strtotime($pedido['data_resposta'])); ?>
            </small>
        </div>
    </div>
    <?php endif; ?>

    <div class="row mt-4">
        <div class="col-12">
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <a href="?pagina=novo-pedido" class="btn btn-primary">📝 Novo Pedido</a>
                <a href="?pagina=acompanhar" class="btn btn-outline-secondary">Nova Consulta</a>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}

/**
 * Funções auxiliares para exibição
 */
function getBadgeColor($status) {
    switch ($status) {
        case 'pendente': return 'warning';
        case 'respondido': return 'success';
        case 'negado': return 'danger';
        case 'em_andamento': return 'info';
        default: return 'secondary';
    }
}

function getPrazoTextColor($prazo_status) {
    switch ($prazo_status) {
        case 'atrasado': return 'danger';
        case 'urgente': return 'danger';
        case 'proximo': return 'warning';
        case 'normal': return 'success';
        default: return 'muted';
    }
}

function getMensagemPrazo($dias_restantes, $prazo_status) {
    switch ($prazo_status) {
        case 'atrasado':
            return "⏰ Pedido atrasado há " . abs($dias_restantes) . " dias";
        case 'urgente':
            return "🚨 " . $dias_restantes . " dias para o prazo final";
        case 'proximo':
            return "⚠️ " . $dias_restantes . " dias para o prazo final";
        case 'normal':
            return "✅ " . $dias_restantes . " dias para o prazo final";
        default:
            return "";
    }
}
?>
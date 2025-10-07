<?php
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'cidadao') {
    header('Location: ?pagina=admin-login');
    exit;
}
?>

<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">📚 Guia do Cidadão - Sistema e-SIC</h4>
                </div>
                <div class="card-body">
                    <div class="accordion" id="ajudaCidadao">
                        <!-- Como fazer um pedido -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading1">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1">
                                    Como fazer um pedido de informação?
                                </button>
                            </h2>
                            <div id="collapse1" class="accordion-collapse collapse show" data-bs-parent="#ajudaCidadao">
                                <div class="accordion-body">
                                    <ol>
                                        <li>Clique no botão "Novo Pedido" no menu principal</li>
                                        <li>Preencha o formulário com sua solicitação</li>
                                        <li>Descreva sua solicitação de forma clara e específica</li>
                                        <li>Se necessário, anexe documentos relevantes</li>
                                        <li>Escolha como deseja receber a resposta (e-mail ou correspondência)</li>
                                        <li>Envie seu pedido</li>
                                        <li>Guarde o número de protocolo para acompanhamento</li>
                                    </ol>
                                </div>
                            </div>
                        </div>

                        <!-- Acompanhar pedido -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading2">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2">
                                    Como acompanhar meu pedido?
                                </button>
                            </h2>
                            <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#ajudaCidadao">
                                <div class="accordion-body">
                                    <ol>
                                        <li>Acesse a opção "Acompanhar" no menu principal</li>
                                        <li>Digite o número do protocolo do seu pedido</li>
                                        <li>Você poderá ver:
                                            <ul>
                                                <li>Status atual do pedido</li>
                                                <li>Prazo para resposta</li>
                                                <li>Respostas recebidas</li>
                                                <li>Histórico de interações</li>
                                            </ul>
                                        </li>
                                    </ol>
                                </div>
                            </div>
                        </div>

                        <!-- Prazos -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading3">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3">
                                    Quais são os prazos para resposta?
                                </button>
                            </h2>
                            <div id="collapse3" class="accordion-collapse collapse" data-bs-parent="#ajudaCidadao">
                                <div class="accordion-body">
                                    <ul>
                                        <li><strong>Prazo inicial:</strong> 20 dias</li>
                                        <li><strong>Prorrogação:</strong> +10 dias (mediante justificativa)</li>
                                        <li><strong>Recurso:</strong> 10 dias após receber a resposta</li>
                                    </ul>
                                    <p class="alert alert-info">
                                        Se você não receber a resposta no prazo, pode entrar com um recurso.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Recursos -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading4">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4">
                                    Como entrar com recurso?
                                </button>
                            </h2>
                            <div id="collapse4" class="accordion-collapse collapse" data-bs-parent="#ajudaCidadao">
                                <div class="accordion-body">
                                    <ol>
                                        <li>Acesse o pedido através do número de protocolo</li>
                                        <li>Clique no botão "Entrar com Recurso"</li>
                                        <li>Justifique o motivo do recurso</li>
                                        <li>Envie o recurso</li>
                                    </ol>
                                    <p class="alert alert-warning">
                                        O recurso deve ser apresentado em até 10 dias após o recebimento da resposta.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Dicas -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading5">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5">
                                    Dicas para um bom pedido
                                </button>
                            </h2>
                            <div id="collapse5" class="accordion-collapse collapse" data-bs-parent="#ajudaCidadao">
                                <div class="accordion-body">
                                    <ul>
                                        <li>Seja claro e objetivo na sua solicitação</li>
                                        <li>Um pedido por vez - evite múltiplas perguntas não relacionadas</li>
                                        <li>Verifique se a informação já está disponível publicamente</li>
                                        <li>Mantenha seus dados de contato atualizados</li>
                                        <li>Guarde sempre o número de protocolo</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
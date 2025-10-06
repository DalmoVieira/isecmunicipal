<?php
// Incluir todas as classes necessárias
require_once '../app/config/DataBase.php';
require_once '../app/middleware/AuthMiddleware.php';
require_once '../app/models/PedidoModel.php';
require_once '../app/controllers/PedidoController.php';
require_once '../app/controllers/AuthController.php';
require_once '../app/libraries/Mailer.php';
require_once '../vendor/autoload.php';

// Iniciar sessão
session_start();

// Conexão com banco
$database = new Database();
$db = $database->getConnection();

// Sistema de rotas
$pagina = $_GET['pagina'] ?? 'admin-login';

// Header
include '../app/views/partials/header.php';

// Conteúdo dinâmico
try {
    switch($pagina) {
        // Rotas públicas
        case 'home':
            include '../app/views/home.php';
            break;
        case 'novo-pedido':
            include '../app/views/novo_pedido.php';
            break;
        case 'processar-pedido':
            $controller = new PedidoController($db);
            $resultado = $controller->processarNovoPedido($_POST);
            
            if ($resultado['success']) {
                include '../app/views/sucesso.php';
            } else {
                $erro = $resultado['message'];
                include '../app/views/novo_pedido.php';
            }
            break;
        case 'acompanhar':
            include '../app/views/acompanhar.php';
            break;
        case 'consultar-pedido':
            // Lógica para consultar pedido
            break;
            
        // Rotas administrativas - Login
        case 'admin-login':
            include '../app/views/admin/login.php';
            break;
        case 'admin-login-processar':
            $auth = new AuthController($database);
            $resultado = $auth->login($_POST['email'], $_POST['senha']);
            
            if ($resultado['success']) {
                header('Location: ?pagina=admin-dashboard');
                exit;
            } else {
                $erro = $resultado['message'];
                include '../app/views/admin/login.php';
            }
            break;
        case 'admin-logout':
            $auth = new AuthController($database);
            $auth->logout();
            header('Location: ?pagina=home');
            exit;
            break;
            
        // Rotas administrativas - Protegidas
        case 'admin-dashboard':
            include '../app/views/admin/dashboard.php';
            break;
        case 'admin-pedidos':
            include '../app/views/admin/pedidos.php';
            break;
        case 'admin-editar-pedido':
            include '../app/views/admin/editar_pedido.php';
            break;
        case 'admin-responder-pedido':
            include '../app/views/admin/responder_pedido.php';
            break;
        case 'admin-relatorios':
            AuthMiddleware::proteger('admin');
            include '../app/views/admin/relatorios.php';
            break;
        case 'admin-usuarios':
            AuthMiddleware::proteger('admin');
            include '../app/views/admin/usuarios.php';
            break;

        case 'consultar-pedido':
            if (isset($_GET['protocolo'])) {
                $protocolo = $_GET['protocolo'];
                $pedidoModel = new PedidoModel($db);
                $pedido = $pedidoModel->buscarPorProtocolo($protocolo);
                
                if ($pedido) {
                    // Mostrar página com os dados do pedido
                    include '../app/views/consultar_pedido.php';
                } else {
                    $erro = "Protocolo não encontrado.";
                    include '../app/views/acompanhar.php';
                }
            } else {
                include '../app/views/acompanhar.php';
            }
            break;
            
        default:
            http_response_code(404);
            include '../app/views/404.php';
    }
} catch (Exception $e) {
    echo "<div class='alert alert-danger m-4'>Erro: " . $e->getMessage() . "</div>";
}

// Footer
include '../app/views/partials/footer.php';
?>
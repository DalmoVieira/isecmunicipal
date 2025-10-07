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

// Limpar sessão ao acessar a página inicial diretamente
if (!isset($_GET['pagina']) || $_GET['pagina'] === '') {
    // Limpar todas as variáveis de sessão
    $_SESSION = array();
    
    // Se houver um cookie de sessão, solicitar ao navegador para excluí-lo
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 3600, '/');
    }
    
    // Destruir a sessão
    session_destroy();
    
    // Iniciar nova sessão
    session_start();
}

// Conexão com banco
$database = new Database();
$db = $database->getConnection();

// Sistema de rotas
$pagina = $_GET['pagina'] ?? 'admin-login';

// Verificar mensagens
if (isset($_GET['msg'])) {
    switch($_GET['msg']) {
        case 'senha_redefinida':
            $sucesso = 'Sua senha foi redefinida com sucesso!';
            break;
        case 'cadastro_sucesso':
            $sucesso = 'Cadastro realizado com sucesso!';
            break;
        case 'logout':
            $sucesso = 'Você saiu do sistema com sucesso!';
            break;
    }
}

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
            
        case 'recuperar-senha':
            include '../app/views/admin/recuperar_senha.php';
            break;
            
        case 'recuperar-senha-processar':
            $auth = new AuthController($db);
            $resultado = $auth->recuperarSenha($_POST['email']);
            
            if ($resultado['success']) {
                $sucesso = $resultado['message'];
            } else {
                $erro = $resultado['message'];
            }
            include '../app/views/admin/recuperar_senha.php';
            break;
            
        case 'redefinir-senha-processar':
            $auth = new AuthController($db);
            $resultado = $auth->redefinirSenha($_POST['token'], $_POST['senha'], $_POST['confirmar_senha']);
            
            if ($resultado['success']) {
                header('Location: ?pagina=admin-login&msg=senha_redefinida');
                exit;
            } else {
                $erro = $resultado['message'];
                include '../app/views/admin/recuperar_senha.php';
            }
            break;
            
        case 'cadastro-externo':
            include '../app/views/admin/cadastro_externo.php';
            break;
            
        case 'cadastro-externo-processar':
            $auth = new AuthController($db);
            $resultado = $auth->cadastrarExterno($_POST);
            
            if ($resultado['success']) {
                header('Location: ?pagina=admin-login&msg=cadastro_sucesso');
                exit;
            } else {
                $erro = $resultado['message'];
                include '../app/views/admin/cadastro_externo.php';
            }
            break;
            
        case 'cadastro-interno':
            include '../app/views/admin/cadastro_interno.php';
            break;
            
        case 'cadastro-interno-processar':
            $auth = new AuthController($db);
            $resultado = $auth->cadastrarInterno($_POST);
            
            if ($resultado['success']) {
                header('Location: ?pagina=admin-login&msg=cadastro_sucesso');
                exit;
            } else {
                $erro = $resultado['message'];
                include '../app/views/admin/cadastro_interno.php';
            }
            break;
        case 'admin-login-processar':
            require_once '../app/config/ReCaptcha.php';
            $auth = new AuthController($db);
            $recaptchaResponse = $_POST['g-recaptcha-response'] ?? null;
            $resultado = $auth->login($_POST['email'], $_POST['senha'], $recaptchaResponse);
            
            if ($resultado['success']) {
                header('Location: ?pagina=admin-dashboard');
                exit;
            } else {
                $erro = $resultado['message'];
                include '../app/views/admin/login.php';
            }
            break;
        case 'admin-logout':
            $auth = new AuthController($db);
            $auth->logout();
            header('Location: ?pagina=admin-login&msg=logout');
            exit;
            break;
            
        // Rotas administrativas - Protegidas
        case 'admin-dashboard':
            AuthMiddleware::proteger();
            include '../app/views/admin/dashboard.php';
            break;
        case 'admin-pedidos':
            AuthMiddleware::proteger();
            include '../app/views/admin/pedidos.php';
            break;
        case 'admin-editar-pedido':
            AuthMiddleware::proteger();
            include '../app/views/admin/editar_pedido.php';
            break;
        case 'admin-responder-pedido':
            AuthMiddleware::proteger();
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

        // Rotas de perfil do usuário
        case 'perfil':
            AuthMiddleware::proteger();
            include '../app/views/admin/perfil.php';
            break;

        case 'perfil-salvar':
            AuthMiddleware::proteger();
            $auth = new AuthController($db);
            $resultado = $auth->atualizarPerfil($_SESSION['user_id'], $_POST);
            
            if ($resultado['success']) {
                $sucesso = $resultado['message'];
            } else {
                $erro = $resultado['message'];
            }
            include '../app/views/admin/perfil.php';
            break;

        // Rotas de Ajuda
        case 'ajuda-cidadao':
            AuthMiddleware::proteger();
            include '../app/views/ajuda_cidadao.php';
            break;

        case 'ajuda-servidor':
            AuthMiddleware::proteger();
            if ($_SESSION['user_role'] !== 'cidadao') {
                include '../app/views/ajuda_servidor.php';
            } else {
                header('Location: ?pagina=admin-login');
                exit;
            }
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
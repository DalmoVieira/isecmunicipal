<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Sistema E-SIC'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/e-sic/public/css/style.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <style>
        .header-esic { 
            background: linear-gradient(135deg, #2c3e50, #3498db);
            color: white;
            padding: 2rem 0;
        }
        .navbar-custom {
            background: #2c3e50 !important;
        }
    </style>
</head>
<body>
    <header class="header-esic">
        <div class="container">
            <div class="text-center">
                <h1 class="display-5">Sistema E-SIC</h1>
                <p class="lead mb-0">Sistema Eletrônico do Serviço de Informação ao Cidadão</p>
            </div>
        </div>
    </header>

    <?php 
    // Verifica se está na página de login ou em outras páginas que não devem mostrar o menu
    $hideMenu = in_array($pagina, ['admin-login', 'recuperar-senha']);
    if (!$hideMenu):
    ?>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <!-- Menu da Esquerda -->
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo isset($_SESSION['user_id']) ? '/e-sic/public/?pagina=admin-dashboard' : '/e-sic/public/'; ?>">🏠 Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/e-sic/public/?pagina=novo-pedido">📝 Novo Pedido</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/e-sic/public/?pagina=acompanhar">🔍 Acompanhar</a>
                    </li>
                </ul>

                <!-- Menu da Direita -->
                <ul class="navbar-nav">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <!-- Links para usuário logado -->
                        <?php if ($_SESSION['user_role'] === 'admin'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="/e-sic/public/?pagina=admin-dashboard">🎛️ Dashboard</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/e-sic/public/?pagina=admin-usuarios">👥 Usuários</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/e-sic/public/?pagina=admin-relatorios">📊 Relatórios</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/e-sic/public/?pagina=ajuda-servidor">❓ Ajuda</a>
                            </li>
                        <?php elseif ($_SESSION['user_role'] === 'servidor'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="/e-sic/public/?pagina=admin-dashboard">🎛️ Dashboard</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/e-sic/public/?pagina=admin-pedidos">📋 Pedidos</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/e-sic/public/?pagina=ajuda-servidor">❓ Ajuda</a>
                            </li>
                        <?php else: ?>
                            <li class="nav-item">
                                <a class="nav-link" href="/e-sic/public/?pagina=ajuda-cidadao">❓ Ajuda</a>
                            </li>
                        <?php endif; ?>
                        
                        <!-- Link para Editar Perfil -->
                        <li class="nav-item">
                            <a class="nav-link" href="/e-sic/public/?pagina=perfil">👤 Editar Perfil</a>
                        </li>
                        
                        <!-- Nome do Usuário -->
                        <li class="nav-item">
                            <span class="nav-link">
                                <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                            </span>
                        </li>
                        
                        <!-- Botão de Sair -->
                        <li class="nav-item">
                            <a class="nav-link text-warning" href="/e-sic/public/?pagina=admin-logout">🚪 Sair</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <?php endif; ?>
    
    <main class="container my-4">
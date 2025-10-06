<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Sistema E-SIC'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/e-sic/public/css/style.css" rel="stylesheet">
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

    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/e-sic/public/">🏠 Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/e-sic/public/novo-pedido">📝 Novo Pedido</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/e-sic/public/acompanhar">🔍 Acompanhar</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container my-4">
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Bootstrap Icons -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
        
        <style>
            :root {
                --brazil-green: #009739;
                --brazil-yellow: #FFDF00;
                --brazil-blue: #002776;
                --brazil-white: #FFFFFF;
                --primary-color: #009739;
                --secondary-color: #FFDF00;
                --success-color: #009739;
                --warning-color: #FFDF00;
                --danger-color: #dc3545;
                --dark-bg: #002776;
                --light-bg: #f8fafc;
            }

            /* Navbar Styles */
            .custom-navbar {
                background: linear-gradient(135deg, #14532d 0%, #166534 50%, #15803d 100%);
                border-bottom: 3px solid #facc15;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            }

            .navbar-brand-custom {
                font-weight: 700;
                font-size: 1.5rem;
                background: linear-gradient(135deg, #facc15 0%, #ffffff 100%);
                -webkit-background-clip: text;
                background-clip: text;
                color: transparent;
            }

            .nav-link-custom {
                color: #f1f5f9 !important;
                font-weight: 500;
                padding: 0.5rem 1rem;
                border-radius: 0.5rem;
                transition: all 0.3s ease;
            }

            .nav-link-custom:hover,
            .nav-link-custom.active {
                background: rgba(250, 204, 21, 0.2);
                color: #ffffff !important;
            }

            .user-info {
                color: #fef9c3;
                font-weight: 600;
            }

            .logout-btn {
                background: #facc15;
                border: 1px solid #fef08a;
                color: #14532d;
                font-weight: 600;
                transition: all 0.3s ease;
            }

            .logout-btn:hover {
                background: #fde047;
                transform: translateY(-1px);
            }

            /* Dashboard Styles */
            .main-dashboard {
                background: linear-gradient(135deg, #f0f9f0 0%, #e8f5e8 50%, #d4f4d4 100%);
                min-height: 100vh;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            }

            .header-section {
                background: linear-gradient(135deg, var(--brazil-white) 0%, #f8fafc 100%);
                border-bottom: 3px solid var(--brazil-yellow);
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
                padding: 1.5rem 0;
                margin-bottom: 2rem;
            }

            .header-content {
                display: flex;
                align-items: center;
                justify-content: space-between;
            }

            .laravel-logo {
                display: flex;
                align-items: center;
                font-size: 1.8rem;
                font-weight: 700;
                color: var(--brazil-blue);
                text-decoration: none;
            }

            .laravel-logo:hover {
                color: var(--brazil-green);
                text-decoration: none;
            }

            .laravel-logo svg {
                width: 40px;
                height: 40px;
                margin-right: 0.75rem;
            }

            .dashboard-title {
                color: var(--brazil-blue);
                font-weight: 700;
                font-size: 1.5rem;
                margin: 0;
                display: flex;
                align-items: center;
            }

            .dashboard-title i {
                color: var(--brazil-green);
                margin-right: 0.5rem;
            }

            .welcome-card {
                background: linear-gradient(135deg, white 0%, #f8fafc 100%);
                border: none;
                border-radius: 1rem;
                box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
                transition: transform 0.3s ease, box-shadow 0.3s ease;
            }

            .welcome-card:hover {
                transform: translateY(-2px);
                box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.15), 0 8px 12px -4px rgba(0, 0, 0, 0.1);
            }

            .welcome-icon {
                width: 80px;
                height: 80px;
                background: linear-gradient(135deg, var(--brazil-green) 0%, #007a2f 100%);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 1.5rem;
                box-shadow: 0 8px 16px -4px rgba(0, 151, 57, 0.3);
            }

            .stats-card {
                background: white;
                border: none;
                border-radius: 1rem;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
                transition: transform 0.3s ease, box-shadow 0.3s ease;
                height: 100%;
            }

            .stats-card:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.15);
            }

            .stats-icon {
                width: 60px;
                height: 60px;
                border-radius: 12px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.5rem;
                color: white;
            }

            .stats-icon.primary {
                background: linear-gradient(135deg, var(--brazil-green) 0%, #007a2f 100%);
            }

            .stats-icon.success {
                background: linear-gradient(135deg, var(--brazil-green) 0%, #007a2f 100%);
            }

            .stats-icon.warning {
                background: linear-gradient(135deg, var(--brazil-yellow) 0%, #e6c700 100%);
                color: var(--brazil-blue) !important;
            }

            .stats-icon.danger {
                background: linear-gradient(135deg, var(--brazil-blue) 0%, #001a5c 100%);
            }

            .stats-number {
                font-size: 2rem;
                font-weight: 700;
                color: #1f2937;
                margin: 0;
            }

            .stats-label {
                color: #6b7280;
                font-size: 0.875rem;
                font-weight: 500;
                margin: 0;
            }

            .quick-actions {
                background: white;
                border: none;
                border-radius: 1rem;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            }

            .action-btn {
                background: linear-gradient(135deg, var(--brazil-green) 0%, #007a2f 100%);
                border: none;
                border-radius: 0.75rem;
                color: white;
                font-weight: 600;
                padding: 0.75rem 1.5rem;
                transition: all 0.3s ease;
                text-decoration: none;
                display: inline-block;
            }

            .action-btn:hover {
                transform: translateY(-1px);
                box-shadow: 0 8px 16px -4px rgba(0, 151, 57, 0.4);
                color: white;
            }

            .recent-activity {
                background: white;
                border: none;
                border-radius: 1rem;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            }

            .activity-item {
                padding: 1rem;
                border-bottom: 1px solid #f3f4f6;
                transition: background-color 0.3s ease;
            }

            .activity-item:last-child {
                border-bottom: none;
            }

            .activity-item:hover {
                background-color: #f8fafc;
            }

            .activity-icon {
                width: 40px;
                height: 40px;
                border-radius: 8px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1rem;
                color: white;
                background: linear-gradient(135deg, var(--brazil-green) 0%, #007a2f 100%);
            }

            .user-greeting {
                background: linear-gradient(135deg, var(--brazil-green) 0%, #007a2f 100%);
                color: white;
                border-radius: 1rem;
                padding: 1.5rem;
                margin-bottom: 2rem;
                box-shadow: 0 8px 16px -4px rgba(0, 151, 57, 0.3);
                border: 3px solid var(--brazil-yellow);
            }

            @media (max-width: 768px) {
                .stats-number {
                    font-size: 1.5rem;
                }
                
                .welcome-icon {
                    width: 60px;
                    height: 60px;
                }
                
                .navbar-collapse {
                    background: linear-gradient(135deg, #14532d 0%, #0f172a 100%);
                    padding: 1rem;
                    border-radius: 0.5rem;
                    margin-top: 1rem;
                }
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <!-- Custom Navbar -->
       <nav class="navbar navbar-expand-lg custom-navbar">
        <div class="container">
            <a class="navbar-brand navbar-brand-custom" href="/inicio">
                <i class="bi bi-flag-fill me-2"></i>
                Sócio Torcedor
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon">
                    <i class="bi bi-list text-white"></i>
                </span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom " href="/inicio">
                            <i class="bi bi-house-door me-1"></i>
                            Início
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom active" href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i>
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="{{ route('noticias.index') }}">
                            <i class="bi bi-newspaper me-1"></i>
                            Notícias
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="{{ route('profile.edit') }}">
                            <i class="bi bi-person me-1"></i>
                            Perfil
                        </a>
                    </li>
                </ul>
                
                <div class="d-flex align-items-center">
                    <span class="user-info me-3">
                        <i class="bi bi-person-circle me-1"></i>
                        {{ Auth::user()->name ?? 'Visitante' }}
                    </span>
                    @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn logout-btn">
                            <i class="bi bi-box-arrow-right me-1"></i>
                            Sair
                        </button>
                    </form>
                    @else
                    <a href="{{ route('login') }}" class="btn logout-btn">
                        <i class="bi bi-box-arrow-in-right me-1"></i>
                        Entrar
                    </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Sectio
                 

        <!-- Dashboard Content -->
        <div class="main-dashboard">
            <!-- Header Section -->
            
            <div class="container py-4">
                <!-- User Greeting -->
                <div class="user-greeting">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h3 class="mb-2 fw-bold">
                                <i class="bi bi-person-circle me-2"></i>
                                Olá, {{ Auth::user()->name ?? 'Usuário' }}!
                            </h3>
                            <p class="mb-0 opacity-90">{{ __("Voce esta logado!") }}</p>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <div class="d-flex align-items-center justify-content-md-end">
                                <i class="bi bi-check-circle-fill me-2" style="font-size: 1.5rem;"></i>
                                <span class="fw-semibold">Status: Online</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Welcome Section -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card welcome-card">
                            <div class="card-body text-center py-5">
                                <div class="welcome-icon">
                                    <i class="bi bi-speedometer2 text-white" style="font-size: 2.5rem;"></i>
                                </div>
                                <h2 class="card-title mb-3 text-dark fw-bold">Bem-vindo ao seu Dashboard!</h2>
                                <p class="card-text text-muted fs-5 mb-0">Gerencie suas atividades e monitore seu progresso</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="row g-4 mb-4">
                    <div class="col-xl-3 col-lg-6 col-md-6">
                        <div class="card stats-card">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center">
                                    <div class="stats-icon primary me-3">
                                        <i class="bi bi-people-fill"></i>
                                    </div>
                                    <div>
                                        <p class="stats-number">1,234</p>
                                        <p class="stats-label">Usuários Ativos</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-lg-6 col-md-6">
                        <div class="card stats-card">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center">
                                    <div class="stats-icon success me-3">
                                        <i class="bi bi-graph-up-arrow"></i>
                                    </div>
                                    <div>
                                        <p class="stats-number">89.5%</p>
                                        <p class="stats-label">Taxa de Sucesso</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-lg-6 col-md-6">
                        <div class="card stats-card">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center">
                                    <div class="stats-icon warning me-3">
                                        <i class="bi bi-clock-fill"></i>
                                    </div>
                                    <div>
                                        <p class="stats-number">24h</p>
                                        <p class="stats-label">Tempo Médio</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-lg-6 col-md-6">
                        <div class="card stats-card">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center">
                                    <div class="stats-icon danger me-3">
                                        <i class="bi bi-exclamation-triangle-fill"></i>
                                    </div>
                                    <div>
                                        <p class="stats-number">3</p>
                                        <p class="stats-label">Alertas Pendentes</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions and Recent Activity -->
                <div class="row g-4">
                    <!-- Quick Actions -->
                    <div class="col-lg-6">
                        <div class="card quick-actions">
                            <div class="card-header bg-transparent border-0 pt-4 pb-0">
                                <h5 class="card-title mb-0 fw-bold">
                                    <i class="bi bi-lightning-charge-fill me-2 text-primary"></i>
                                    Ações Rápidas
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-sm-6">
                                        <a href="/inicio" class="action-btn w-100 text-center">
                                            <i class="bi bi-house-door me-2"></i>
                                            Página Inicial
                                        </a>
                                    </div>
                                    <div class="col-sm-6">
                                        <a href="{{ route('noticias.index') }}" class="action-btn w-100 text-center">
                                            <i class="bi bi-newspaper me-2"></i>
                                            Ver Notícias
                                        </a>
                                    </div>
                                    <div class="col-sm-6">
                                        <a href="{{ route('profile.edit') }}" class="action-btn w-100 text-center">
                                            <i class="bi bi-person me-2"></i>
                                            Meu Perfil
                                        </a>
                                    </div>
                                    <div class="col-sm-6">
                                        <a href="#" class="action-btn w-100 text-center">
                                            <i class="bi bi-gear me-2"></i>
                                            Configurações
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="col-lg-6">
                        <div class="card recent-activity">
                            <div class="card-header bg-transparent border-0 pt-4 pb-0">
                                <h5 class="card-title mb-0 fw-bold">
                                    <i class="bi bi-clock-history me-2 text-primary"></i>
                                    Atividade Recente
                                </h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="activity-item">
                                    <div class="d-flex align-items-center">
                                        <div class="activity-icon me-3">
                                            <i class="bi bi-person-check"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="mb-1 fw-semibold">Novo usuário registrado</p>
                                            <small class="text-muted">Há 2 minutos</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="activity-item">
                                    <div class="d-flex align-items-center">
                                        <div class="activity-icon me-3">
                                            <i class="bi bi-file-earmark-text"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="mb-1 fw-semibold">Relatório gerado</p>
                                            <small class="text-muted">Há 15 minutos</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="activity-item">
                                    <div class="d-flex align-items-center">
                                        <div class="activity-icon me-3">
                                            <i class="bi bi-shield-check"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="mb-1 fw-semibold">Sistema atualizado</p>
                                            <small class="text-muted">Há 1 hora</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="activity-item">
                                    <div class="d-flex align-items-center">
                                        <div class="activity-icon me-3">
                                            <i class="bi bi-envelope"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="mb-1 fw-semibold">Nova mensagem recebida</p>
                                            <small class="text-muted">Há 2 horas</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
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

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            /* Estilos para o Dashboard */
            .stat-card {
                background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
                border-left: 4px solid;
                transition: all 0.3s ease;
            }
            .stat-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            }
            .stat-card-1 { border-color: #0ea5e9; }
            .stat-card-2 { border-color: #f59e0b; }
            .stat-card-3 { border-color: #10b981; }
            .stat-card-4 { border-color: #ef4444; }
            
            .quick-action {
                background: white;
                border-radius: 10px;
                transition: all 0.3s ease;
            }
            .quick-action:hover {
                transform: translateY(-3px);
                box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            }
            
            .recent-activity {
                border-left: 3px solid #0ea5e9;
            }

            /* Estilos para a Navbar */
            .navbar-gradient {
                background: linear-gradient(135deg, #1e293b 0%, #334155 50%, #0f172a 100%);
            }
            
            .navbar-mobile-gradient {
                background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            }
            
            .logo-text-gradient {
                background: linear-gradient(135deg, #67e8f9 0%, #ffffff 100%);
                -webkit-background-clip: text;
                background-clip: text;
                color: transparent;
            }
            
            .nav-link-active {
                background: rgba(6, 182, 212, 0.2);
                color: #ffffff;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            }
            
            .nav-link-hover:hover {
                background: rgba(71, 85, 105, 0.5);
                color: #bae6fd;
            }
            
            .user-badge {
                background: rgba(71, 85, 105, 0.3);
                border: 1px solid #475569;
            }
            
            .logout-button {
                background: #0891b2;
                border: 1px solid #22d3ee;
                transition: all 0.3s ease;
            }
            
            .logout-button:hover {
                background: #0e7490;
                transform: translateY(-1px);
                box-shadow: 0 4px 12px rgba(6, 182, 212, 0.3);
            }

            /* Animações suaves */
            .smooth-transition {
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }

            /* Efeitos de hover globais */
            .hover-lift:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white dark:bg-gray-800 shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
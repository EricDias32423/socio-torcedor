<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Perfil - Sócio Torcedor</title>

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
                --brazil-green-dark: #007a2f;
                --brazil-green-light: #00c04a;
                --brazil-yellow-dark: #e6c700;
                --brazil-yellow-light: #fff269;
            }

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

            .profile-container {
                background: linear-gradient(135deg, #f0f9f0 0%, #e6f7e6 50%, #fff9e6 100%);
                min-height: 100vh;
                padding: 2rem 0;
            }

            /* Container principal com margens laterais */
            .profile-main-container {
                max-width: 1200px;
                margin: 0 auto;
                padding: 0 20px;
            }

            .profile-hero {
                background: linear-gradient(135deg, var(--brazil-green) 0%, var(--brazil-green-dark) 50%, var(--brazil-yellow) 100%);
                color: var(--brazil-white);
                padding: 3rem 2rem;
                text-align: center;
                border-radius: 20px;
                margin-bottom: 2rem;
                box-shadow: 0 10px 30px rgba(0, 151, 57, 0.3);
                position: relative;
                overflow: hidden;
            }

            .profile-hero::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="3" fill="rgba(255,255,255,0.1)"/><circle cx="80" cy="40" r="2" fill="rgba(255,255,255,0.1)"/><circle cx="40" cy="80" r="4" fill="rgba(255,255,255,0.1)"/><circle cx="70" cy="70" r="2" fill="rgba(255,255,255,0.1)"/></svg>') repeat;
            }

            .profile-hero-content {
                position: relative;
                z-index: 2;
            }

            .profile-hero h1 {
                font-size: 2.5rem;
                font-weight: 900;
                margin-bottom: 1rem;
                text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            }

            .profile-hero p {
                font-size: 1.2rem;
                opacity: 0.9;
                max-width: 600px;
                margin: 0 auto;
            }

            .profile-section {
                background: var(--brazil-white);
                border-radius: 20px;
                padding: 2.5rem;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
                transition: all 0.3s ease;
                position: relative;
                overflow: hidden;
                border: 3px solid transparent;
                margin-bottom: 2rem;
                /* Garantindo que não encoste nas bordas */
                margin-left: 0;
                margin-right: 0;
            }

            .profile-section::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 6px;
                background: linear-gradient(90deg, var(--brazil-green), var(--brazil-yellow));
            }

            .profile-section:hover {
                transform: translateY(-5px);
                box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
                border-color: var(--brazil-yellow);
            }

            .section-header {
                border-bottom: 3px solid var(--brazil-yellow);
                padding-bottom: 1.5rem;
                margin-bottom: 2rem;
                background: linear-gradient(135deg, #f8fff8 0%, #fffef0 100%);
                padding: 1.5rem;
                border-radius: 15px;
                margin: -1.5rem -1.5rem 2rem -1.5rem;
            }

            .section-title {
                font-size: 1.8rem;
                font-weight: 800;
                color: var(--brazil-green-dark);
                margin: 0;
                display: flex;
                align-items: center;
                gap: 0.75rem;
            }

            .section-title i {
                color: var(--brazil-yellow);
                font-size: 2rem;
            }

            .section-description {
                color: var(--brazil-green-dark);
                font-size: 1.1rem;
                margin-top: 0.75rem;
                font-weight: 500;
            }

            .form-input-custom {
                border: 3px solid #e2e8f0;
                border-radius: 12px;
                padding: 1rem 1.25rem;
                font-size: 1.1rem;
                transition: all 0.3s ease;
                width: 100%;
                background: #f8fff8;
            }

            .form-input-custom:focus {
                border-color: var(--brazil-green);
                box-shadow: 0 0 0 4px rgba(0, 151, 57, 0.2);
                outline: none;
                background: var(--brazil-white);
            }

            .btn-primary-custom {
                background: linear-gradient(135deg, var(--brazil-green) 0%, var(--brazil-green-dark) 100%);
                color: var(--brazil-white);
                border: none;
                padding: 1rem 2.5rem;
                border-radius: 12px;
                font-weight: 700;
                font-size: 1.1rem;
                transition: all 0.3s ease;
                cursor: pointer;
                box-shadow: 0 4px 15px rgba(0, 151, 57, 0.3);
            }

            .btn-primary-custom:hover {
                transform: translateY(-3px);
                box-shadow: 0 8px 25px rgba(0, 151, 57, 0.5);
                background: linear-gradient(135deg, var(--brazil-green-light) 0%, var(--brazil-green) 100%);
            }

            .btn-danger-custom {
                background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
                color: var(--brazil-white);
                border: none;
                padding: 1rem 2.5rem;
                border-radius: 12px;
                font-weight: 700;
                font-size: 1.1rem;
                transition: all 0.3s ease;
                cursor: pointer;
                box-shadow: 0 4px 15px rgba(220, 38, 38, 0.3);
            }

            .btn-danger-custom:hover {
                transform: translateY(-3px);
                box-shadow: 0 8px 25px rgba(220, 38, 38, 0.5);
            }

            .btn-secondary-custom {
                background: linear-gradient(135deg, var(--brazil-yellow) 0%, var(--brazil-yellow-dark) 100%);
                color: var(--brazil-blue);
                border: none;
                padding: 1rem 2.5rem;
                border-radius: 12px;
                font-weight: 700;
                font-size: 1.1rem;
                transition: all 0.3s ease;
                cursor: pointer;
                box-shadow: 0 4px 15px rgba(255, 223, 0, 0.3);
            }

            .btn-secondary-custom:hover {
                transform: translateY(-3px);
                box-shadow: 0 8px 25px rgba(255, 223, 0, 0.5);
                background: linear-gradient(135deg, var(--brazil-yellow-light) 0%, var(--brazil-yellow) 100%);
            }

            .success-message {
                background: linear-gradient(135deg, var(--brazil-green) 0%, var(--brazil-green-dark) 100%);
                color: white;
                padding: 1rem 1.5rem;
                border-radius: 12px;
                margin-top: 1rem;
                font-weight: 600;
                box-shadow: 0 4px 15px rgba(0, 151, 57, 0.3);
                border-left: 5px solid var(--brazil-yellow);
            }

            .error-message {
                background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
                color: white;
                padding: 1rem 1.5rem;
                border-radius: 12px;
                margin-top: 1rem;
                font-weight: 600;
                box-shadow: 0 4px 15px rgba(220, 38, 38, 0.3);
            }

            .verification-button {
                background: linear-gradient(135deg, var(--brazil-yellow) 0%, var(--brazil-yellow-dark) 100%);
                color: var(--brazil-blue);
                border: none;
                padding: 0.75rem 1.5rem;
                border-radius: 10px;
                font-weight: 700;
                transition: all 0.3s ease;
                cursor: pointer;
                box-shadow: 0 4px 12px rgba(255, 223, 0, 0.3);
            }

            .verification-button:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(255, 223, 0, 0.4);
            }

            .password-strength {
                margin-top: 0.5rem;
                padding: 1rem;
                background: #f8fff8;
                border-radius: 10px;
                border-left: 4px solid var(--brazil-yellow);
            }

            .password-strength h4 {
                color: var(--brazil-green-dark);
                margin-bottom: 0.5rem;
                font-weight: 600;
            }

            .password-strength ul {
                list-style: none;
                padding-left: 0;
            }

            .password-strength li {
                padding: 0.25rem 0;
                color: var(--brazil-green-dark);
            }

            .password-strength li::before {
                content: '✓ ';
                color: var(--brazil-green);
                font-weight: bold;
            }

            .user-avatar {
                width: 120px;
                height: 120px;
                background: linear-gradient(135deg, var(--brazil-green) 0%, var(--brazil-yellow) 100%);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 1.5rem;
                font-size: 3rem;
                color: var(--brazil-white);
                box-shadow: 0 8px 25px rgba(0, 151, 57, 0.4);
                border: 4px solid var(--brazil-yellow);
            }

            .stats-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 1.5rem;
                margin: 2rem 0;
            }

            .stat-card {
                background: linear-gradient(135deg, #f8fff8 0%, #fffef0 100%);
                padding: 1.5rem;
                border-radius: 15px;
                text-align: center;
                border: 2px solid var(--brazil-yellow);
            }

            .stat-number {
                font-size: 2.5rem;
                font-weight: 900;
                color: var(--brazil-green);
                margin-bottom: 0.5rem;
            }

            .stat-label {
                color: var(--brazil-green-dark);
                font-weight: 600;
            }

            /* Ajustes para garantir que não encoste nas bordas */
            .content-wrapper {
                max-width: 100%;
                overflow-x: hidden;
            }

            .section-content {
                width: 100%;
                max-width: 100%;
            }

            @media (max-width: 768px) {
                .profile-main-container {
                    padding: 0 15px;
                }

                .profile-hero {
                    padding: 2rem 1rem;
                    margin: 0 0 1.5rem 0;
                }
                
                .profile-hero h1 {
                    font-size: 2rem;
                }
                
                .profile-section {
                    padding: 1.5rem;
                    margin-bottom: 1.5rem;
                    border-radius: 15px;
                }
                
                .section-title {
                    font-size: 1.5rem;
                }
                
                .btn-primary-custom,
                .btn-danger-custom,
                .btn-secondary-custom {
                    width: 100%;
                    margin-bottom: 0.5rem;
                }
                
                .stats-grid {
                    grid-template-columns: 1fr;
                    gap: 1rem;
                }

                .section-header {
                    margin: -1rem -1rem 1.5rem -1rem;
                    padding: 1rem;
                }
            }

            @media (max-width: 576px) {
                .profile-main-container {
                    padding: 0 10px;
                }

                .profile-hero {
                    padding: 1.5rem 1rem;
                    border-radius: 15px;
                }

                .profile-section {
                    padding: 1rem;
                    border-radius: 12px;
                }

                .section-header {
                    margin: -0.5rem -0.5rem 1rem -0.5rem;
                    padding: 1rem;
                }
            }
        </style>
    </head>
    <body>
        <!-- Custom Navbar Padronizada -->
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
                            <a class="nav-link nav-link-custom" href="/inicio">
                                <i class="bi bi-house-door me-1"></i>
                                Início
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-link-custom" href="{{ route('dashboard') }}">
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
                            <a class="nav-link nav-link-custom active" href="{{ route('profile.edit') }}">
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

        <div class="profile-container">
            <div class="profile-main-container">
                <div class="content-wrapper">
                    <!-- Hero Section -->
                    <div class="profile-hero">
                        <div class="profile-hero-content">
                            <div class="user-avatar">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <h1>Bem-vindo, {{ Auth::user()->name }}!</h1>
                            <p>Gerencie suas informações pessoais, segurança e preferências da conta</p>
                        </div>
                    </div>

                    <!-- User Stats -->
                    <div class="profile-section">
                        <div class="stats-grid">
                            <div class="stat-card">
                                <div class="stat-number">1</div>
                                <div class="stat-label">Conta Ativa</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-number">100%</div>
                                <div class="stat-label">Perfil Completo</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-number">✓</div>
                                <div class="stat-label">Verificado</div>
                            </div>
                        </div>
                    </div>

                    <!-- Update Profile Information -->
                    <div class="profile-section">
                        <div class="section-header">
                            <h2 class="section-title">
                                <i>👤</i> Informações do Perfil
                            </h2>
                            <p class="section-description">
                                Atualize suas informações pessoais e endereço de e-mail
                            </p>
                        </div>

                        <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
                            @csrf
                            @method('patch')

                            <div>
                                <x-input-label for="name" :value="__('Nome Completo')" />
                                <x-text-input id="name" name="name" type="text" class="form-input-custom mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                                <x-input-error class="mt-2" :messages="$errors->get('name')" />
                            </div>

                            <div>
                                <x-input-label for="email" :value="__('E-mail')" />
                                <x-text-input id="email" name="email" type="email" class="form-input-custom mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
                                <x-input-error class="mt-2" :messages="$errors->get('email')" />

                                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                                    <div class="mt-4 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                                        <p class="text-sm text-yellow-800">
                                            {{ __('Seu endereço de e-mail não está verificado.') }}

                                            <button form="send-verification" class="verification-button ms-2">
                                                {{ __('Clique aqui para reenviar o e-mail de verificação.') }}
                                            </button>
                                        </p>

                                        @if (session('status') === 'verification-link-sent')
                                            <p class="mt-2 text-sm font-medium text-green-600">
                                                {{ __('Um novo link de verificação foi enviado para o seu e-mail.') }}
                                            </p>
                                        @endif
                                    </div>
                                @endif
                            </div>

                            <div class="flex items-center gap-4">
                                <button type="submit" class="btn-primary-custom">
                                    {{ __('Salvar Alterações') }}
                                </button>

                                @if (session('status') === 'profile-updated')
                                    <div class="success-message">
                                        {{ __('Perfil atualizado com sucesso! 🎉') }}
                                    </div>
                                @endif
                            </div>
                        </form>
                    </div>

                    <!-- Update Password -->
                    <div class="profile-section">
                        <div class="section-header">
                            <h2 class="section-title">
                                <i>🔒</i> Segurança da Conta
                            </h2>
                            <p class="section-description">
                                Mantenha sua conta segura com uma senha forte e atualizada
                            </p>
                        </div>

                        <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
                            @csrf
                            @method('put')

                            <div>
                                <x-input-label for="update_password_current_password" :value="__('Senha Atual')" />
                                <x-text-input id="update_password_current_password" name="current_password" type="password" class="form-input-custom mt-1 block w-full" autocomplete="current-password" />
                                <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="update_password_password" :value="__('Nova Senha')" />
                                <x-text-input id="update_password_password" name="password" type="password" class="form-input-custom mt-1 block w-full" autocomplete="new-password" />
                                <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="update_password_password_confirmation" :value="__('Confirmar Nova Senha')" />
                                <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-input-custom mt-1 block w-full" autocomplete="new-password" />
                                <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
                            </div>

                            <div class="password-strength">
                                <h4>Dicas para uma senha forte:</h4>
                                <ul>
                                    <li>Use pelo menos 8 caracteres</li>
                                    <li>Combine letras maiúsculas e minúsculas</li>
                                    <li>Inclua números e caracteres especiais</li>
                                    <li>Evite informações pessoais</li>
                                </ul>
                            </div>

                            <div class="flex items-center gap-4">
                                <button type="submit" class="btn-primary-custom">
                                    {{ __('Atualizar Senha') }}
                                </button>

                                @if (session('status') === 'password-updated')
                                    <div class="success-message">
                                        {{ __('Senha atualizada com sucesso! 🔐') }}
                                    </div>
                                @endif
                            </div>
                        </form>
                    </div>

                    <!-- Delete User -->
                    <div class="profile-section">
                        <div class="section-header">
                            <h2 class="section-title">
                                <i>⚠️</i> Zona de Perigo
                            </h2>
                            <p class="section-description">
                                Ações irreversíveis que afetam permanentemente sua conta
                            </p>
                        </div>

                        <div class="space-y-6">
                            <div class="p-4 bg-red-50 border border-red-200 rounded-lg">
                                <h3 class="text-lg font-semibold text-red-800 mb-2">Excluir Conta Permanentemente</h3>
                                <p class="text-red-700">
                                    Uma vez que sua conta for excluída, todos os seus recursos e dados serão permanentemente apagados. 
                                    Antes de excluir sua conta, faça o download de quaisquer dados ou informações que deseja manter.
                                </p>

                                <button
                                    x-data=""
                                    x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
                                    class="btn-danger-custom mt-4"
                                >{{ __('Excluir Minha Conta') }}</button>
                            </div>
                        </div>

                        <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
                            <div class="p-6 bg-white rounded-lg shadow-xl">
                                <h2 class="text-lg font-medium text-gray-900 mb-4">
                                    {{ __('Tem certeza que deseja excluir sua conta?') }}
                                </h2>

                                <p class="mt-1 text-sm text-gray-600 mb-6">
                                    {{ __('Esta ação não pode ser desfeita. Todos os seus dados serão permanentemente excluídos. Digite sua senha para confirmar que deseja excluir permanentemente sua conta.') }}
                                </p>

                                <form method="post" action="{{ route('profile.destroy') }}" class="space-y-6">
                                    @csrf
                                    @method('delete')

                                    <div>
                                        <x-input-label for="password" value="{{ __('Senha') }}" class="sr-only" />
                                        <x-text-input
                                            id="password"
                                            name="password"
                                            type="password"
                                            class="form-input-custom mt-1 block w-full"
                                            placeholder="{{ __('Digite sua senha para confirmar') }}"
                                        />
                                        <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
                                    </div>

                                    <div class="flex justify-end gap-3">
                                        <button type="button" x-on:click="$dispatch('close')" class="btn-secondary-custom">
                                            {{ __('Cancelar') }}
                                        </button>

                                        <button type="submit" class="btn-danger-custom">
                                            {{ __('Excluir Conta Permanentemente') }}
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </x-modal>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
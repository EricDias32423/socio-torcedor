<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Notícias - Sócio Torcedor</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Estilo customizado -->
    <style>
        :root {
            --brazil-green: #009739;
            --brazil-yellow: #FFDF00;
            --brazil-blue: #002776;
            --brazil-white: #FFFFFF;
            --primary-color: #009739;
            --secondary-color: #FFDF00;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #009739, #ffdf00);
            margin: 0;
            padding: 0;
            color: #fff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* Navbar Padronizada */
        .custom-navbar {
            background-color: var(--brazil-green);
            padding: 10px 30px;
            border-bottom: 3px solid var(--brazil-yellow);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
            z-index: 1000;
            width: 100%;
            border-radius: 0;
            margin: 0;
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

        /* Conteúdo */
        h1 {
            margin-top: 40px;
            font-size: 2.5rem;
            color: #002776;
            background-color: #ffdf00;
            padding: 10px 20px;
            border-radius: 12px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.3);
        }

        table {
            width: 90%;
            max-width: 1000px;
            margin-top: 30px;
            border-collapse: collapse;
            background-color: white;
            color: #002776;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        th {
            background-color: #009739;
            color: #fff;
            text-transform: uppercase;
            padding: 15px;
            font-weight: 600;
        }

        td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background-color: #ffdf00;
            color: #002776;
            transition: 0.3s;
        }

        .footer {
            margin-top: 40px;
            color: #002776;
            font-weight: 600;
            background: rgba(255, 255, 255, 0.8);
            padding: 10px 20px;
            border-radius: 8px;
        }

        /* Barra de pesquisa aprimorada */
        .filtro-container {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(255, 255, 255, 0.85) 100%);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            margin: 30px auto;
            max-width: 95%;
            border: 2px solid rgba(255, 223, 0, 0.3);
            backdrop-filter: blur(10px);
        }

        .filtro-container form {
            margin: 0;
        }

        .filtro-title {
            text-align: center;
            margin-bottom: 20px;
            color: #002776;
        }

        .filtro-title h3 {
            font-weight: 700;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .filtro-title p {
            color: #666;
            font-size: 14px;
        }

        .filtro-label {
            color: #002776;
            font-weight: 600;
            margin-bottom: 8px;
            display: block;
        }

        .form-control {
            border-radius: 10px;
            border: 2px solid #e0e0e0;
            padding: 12px 15px;
            font-size: 15px;
            transition: all 0.3s ease;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.05);
            background-color: rgba(255, 255, 255, 0.9);
        }

        .form-control:focus {
            border-color: #009739;
            box-shadow: 0 0 0 0.25rem rgba(0, 151, 57, 0.25);
            background-color: white;
        }

        .btn-filtrar {
            background: linear-gradient(to right, #009739, #007a30);
            border: none;
            border-radius: 10px;
            padding: 12px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 151, 57, 0.3);
            color: white;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-filtrar:hover {
            background: linear-gradient(to right, #007a30, #006325);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 151, 57, 0.4);
            color: white;
        }

        .btn-filtrar:active {
            transform: translateY(0);
        }

        .input-group-custom {
            position: relative;
        }

        .input-group-custom i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #009739;
            z-index: 5;
        }

        .input-group-custom input {
            padding-left: 45px;
        }

        @media (max-width: 768px) {
            table {
                font-size: 14px;
            }

            h1 {
                font-size: 1.8rem;
            }

            .navbar-collapse {
                background: linear-gradient(135deg, #14532d 0%, #0f172a 100%);
                padding: 1rem;
                border-radius: 0.5rem;
                margin-top: 1rem;
            }

            .filtro-container {
                padding: 20px 15px;
            }

            .btn-filtrar {
                margin-top: 15px;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg custom-navbar">
        <div class="container">
            <a class="navbar-brand navbar-brand-custom" href="{{ route('dashboard') }}">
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
                        <a class="nav-link nav-link-custom" href="{{ route('inicio') }}">
                            <i class="bi bi-house-door me-1"></i> Início
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom active" href="{{ route('noticias.index') }}">
                            <i class="bi bi-newspaper me-1"></i> Notícias
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="/tabela">
                            <i class="bi bi-table me-1"></i> Tabela
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="{{ route('profile.edit') }}">
                            <i class="bi bi-person me-1"></i> Perfil
                        </a>
                    </li>
                </ul>

                <div class="d-flex align-items-center">
                    <span class="user-info me-3">
                        <i class="bi bi-person-circle me-1"></i>
                        {{ Auth::user()->name }}
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn logout-btn">
                            <i class="bi bi-box-arrow-right me-1"></i> Sair
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Filtro Aprimorado -->
    <div class="filtro-container">
        <div class="filtro-title">
            <h3><i class="bi bi-search"></i> Pesquisar Notícias</h3>
            <p>Encontre as notícias mais recentes da Seleção Brasileira</p>
        </div>
        
        <form action="{{route('mostra_notica_filtro')}}" method="POST">
            @csrf
            <div class="row justify-content-center align-items-end">
                <div class="col-lg-8 col-md-7 col-sm-12">
                    <div class="input-group-custom">
                        <i class="bi bi-newspaper"></i>
                        <label for="noticia_selecao" class="filtro-label">Notícias da Seleção</label>
                        <input type="text" class="form-control form-control-lg" name="noticia_selecao" id="noticia_selecao" placeholder="Digite o termo de pesquisa...">
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-12">
                    <button type="submit" class="btn btn-filtrar">
                        <i class="bi bi-funnel"></i> Filtrar
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Conteúdo Principal -->
    <h1>🇧🇷 Notícias da Seleção Brasileira 🇧🇷</h1>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Conteúdo</th>
                <th>Autor</th>
                <th>Categoria</th>
                <th>Criado em</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($noticias as $noticia)
                <tr>
                    <td>{{ $noticia->id }}</td>
                    <td>{{ $noticia->titulo }}</td>
                    <td>{{ $noticia->conteudo }}</td>
                    <td>{{ $noticia->autor }}</td>
                    <td>{{ $noticia->categoria }}</td>
                    <td>{{ \Carbon\Carbon::parse($noticia->created_at)->format('d/m/Y H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Rodapé -->
    <div class="footer">
        🇧🇷 Feito com orgulho pelo torcedor da Seleção Brasileira 🇧🇷
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
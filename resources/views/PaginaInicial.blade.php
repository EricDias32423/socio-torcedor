<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sócio Seleção - Programa Oficial da Seleção Brasileira</title>
    <meta name="description" content="Seja sócio da Seleção Brasileira e viva experiências únicas com benefícios exclusivos, ingressos prioritários e produtos oficiais.">
    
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
            --brazil-blue-dark: #001a5c;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        /* Navbar Styles - Padronizada */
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

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, var(--brazil-green) 0%, var(--brazil-green-dark) 100%);
            color: var(--brazil-white);
            padding: 6rem 0 4rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="2" fill="rgba(255,223,0,0.1)"/></svg>') repeat;
            animation: float 20s infinite linear;
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            100% { transform: translateY(-100px); }
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 900;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .hero p {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .cta-button {
            display: inline-block;
            background: var(--brazil-yellow);
            color: var(--brazil-blue);
            padding: 1rem 2rem;
            font-size: 1.2rem;
            font-weight: 700;
            text-decoration: none;
            border-radius: 50px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 223, 0, 0.4);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(255, 223, 0, 0.6);
            color: var(--brazil-blue);
            text-decoration: none;
        }

        /* Planos Section */
        .planos {
            padding: 4rem 0;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--brazil-blue);
            margin-bottom: 3rem;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--brazil-yellow);
            border-radius: 2px;
        }

        .planos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .plano-card {
            background: var(--brazil-white);
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            border: 3px solid transparent;
        }

        .plano-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--brazil-green), var(--brazil-yellow), var(--brazil-blue));
        }

        .plano-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            border-color: var(--brazil-yellow);
        }

        .plano-card.destaque {
            border-color: var(--brazil-yellow);
            transform: scale(1.05);
        }

        .plano-card.destaque::before {
            height: 8px;
        }

        .plano-nome {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--brazil-blue);
            margin-bottom: 1rem;
            text-align: center;
        }

        .plano-preco {
            text-align: center;
            margin-bottom: 2rem;
        }

        .preco-valor {
            font-size: 3rem;
            font-weight: 900;
            color: var(--brazil-green);
        }

        .preco-periodo {
            color: #666;
            font-size: 1rem;
        }

        .plano-beneficios {
            list-style: none;
            margin-bottom: 2rem;
        }

        .plano-beneficios li {
            padding: 0.5rem 0;
            position: relative;
            padding-left: 2rem;
        }

        .plano-beneficios li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: var(--brazil-green);
            font-weight: bold;
            font-size: 1.2rem;
        }

        .plano-botao {
            display: block;
            width: 100%;
            text-align: center;
            background: var(--brazil-green);
            color: var(--brazil-white);
            padding: 1rem;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .plano-botao:hover {
            background: var(--brazil-green-dark);
            transform: translateY(-2px);
            color: var(--brazil-white);
            text-decoration: none;
        }

        .plano-card.destaque .plano-botao {
            background: var(--brazil-yellow);
            color: var(--brazil-blue);
        }

        .plano-card.destaque .plano-botao:hover {
            background: #e6c700;
            color: var(--brazil-blue);
        }

        /* Benefícios Section */
        .beneficios {
            padding: 4rem 0;
            background: var(--brazil-white);
        }

        .beneficios-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .beneficio-card {
            text-align: center;
            padding: 2rem;
            border-radius: 15px;
            background: linear-gradient(135deg, #f8f9fa 0%, #fff 100%);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .beneficio-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .beneficio-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--brazil-green), var(--brazil-green-dark));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            color: var(--brazil-white);
            box-shadow: 0 4px 15px rgba(0, 151, 57, 0.3);
        }

        .beneficio-titulo {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--brazil-blue);
            margin-bottom: 1rem;
        }

        .beneficio-descricao {
            color: #666;
            line-height: 1.6;
        }

        /* Testemunhos Section */
        .testemunhos {
            padding: 4rem 0;
            background: linear-gradient(135deg, var(--brazil-blue) 0%, var(--brazil-blue-dark) 100%);
            color: var(--brazil-white);
        }

        .testemunhos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .testemunho-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 2rem;
            border: 1px solid rgba(255, 223, 0, 0.3);
            transition: all 0.3s ease;
        }

        .testemunho-card:hover {
            transform: translateY(-5px);
            border-color: var(--brazil-yellow);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .testemunho-texto {
            font-style: italic;
            margin-bottom: 1.5rem;
            font-size: 1.1rem;
            line-height: 1.6;
        }

        .testemunho-autor {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .autor-avatar {
            width: 50px;
            height: 50px;
            background: var(--brazil-yellow);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: var(--brazil-blue);
        }

        .autor-info h4 {
            margin: 0;
            font-weight: 600;
        }

        .autor-info p {
            margin: 0;
            opacity: 0.8;
            font-size: 0.9rem;
        }

        /* CTA Final */
        .cta-final {
            padding: 4rem 0;
            background: linear-gradient(135deg, var(--brazil-yellow) 0%, #e6c700 100%);
            text-align: center;
            color: var(--brazil-blue);
        }

        .cta-final h2 {
            font-size: 2.5rem;
            font-weight: 900;
            margin-bottom: 1rem;
        }

        .cta-final p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .cta-final .cta-button {
            background: var(--brazil-green);
            color: var(--brazil-white);
            box-shadow: 0 4px 15px rgba(0, 151, 57, 0.4);
        }

        .cta-final .cta-button:hover {
            background: var(--brazil-green-dark);
            color: var(--brazil-white);
            box-shadow: 0 8px 25px rgba(0, 151, 57, 0.6);
        }

        /* Footer */
        .footer {
            background: var(--brazil-blue-dark);
            color: var(--brazil-white);
            padding: 3rem 0 1rem;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-section h3 {
            color: var(--brazil-yellow);
            margin-bottom: 1rem;
            font-weight: 700;
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section ul li {
            margin-bottom: 0.5rem;
        }

        .footer-section ul li a {
            color: var(--brazil-white);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-section ul li a:hover {
            color: var(--brazil-yellow);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 223, 0, 0.3);
            padding-top: 1rem;
            text-align: center;
            opacity: 0.8;
        }

        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
        }

        /* Responsividade */
        @media (max-width: 768px) {
            .hero {
                padding: 5rem 0 3rem;
            }
            
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .hero p {
                font-size: 1.1rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .planos-grid {
                grid-template-columns: 1fr;
            }
            
            .plano-card.destaque {
                transform: none;
            }
            
            .beneficios-grid {
                grid-template-columns: 1fr;
            }
            
            .testemunhos-grid {
                grid-template-columns: 1fr;
            }
            
            .cta-final h2 {
                font-size: 2rem;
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
                        <a class="nav-link nav-link-custom active" href="/inicio">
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
                        <a class="nav-link nav-link-custom " href="/tabela">
                            <i class="bi bi-table me-1"></i> Tabela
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

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Seja Sócio da Seleção!</h1>
                <p>Viva a paixão pelo futebol brasileiro com benefícios exclusivos e experiências únicas</p>
                <a href="#planos" class="cta-button">Escolha seu Plano</a>
            </div>
        </div>
    </section>

    <!-- Planos Section -->
    <section class="planos" id="planos">
        <div class="container">
            <h2 class="section-title">Nossos Planos</h2>
            <div class="planos-grid">
                <div class="plano-card">
                    <h3 class="plano-nome">Torcedor</h3>
                    <div class="plano-preco">
                        <span class="preco-valor">R$ 29</span>
                        <span class="preco-periodo">/mês</span>
                    </div>
                    <ul class="plano-beneficios">
                        <li>Acesso ao app oficial</li>
                        <li>Conteúdo exclusivo</li>
                        <li>Desconto em produtos</li>
                        <li>Newsletter semanal</li>
                    </ul>
                    <a href="#" class="plano-botao">Assinar Agora</a>
                </div>

                <div class="plano-card destaque">
                    <h3 class="plano-nome">Fanático</h3>
                    <div class="plano-preco">
                        <span class="preco-valor">R$ 59</span>
                        <span class="preco-periodo">/mês</span>
                    </div>
                    <ul class="plano-beneficios">
                        <li>Todos os benefícios do Torcedor</li>
                        <li>Ingressos com desconto</li>
                        <li>Acesso a treinos</li>
                        <li>Meet & Greet com jogadores</li>
                        <li>Kit exclusivo anual</li>
                    </ul>
                    <a href="#" class="plano-botao">Assinar Agora</a>
                </div>

                <div class="plano-card">
                    <h3 class="plano-nome">Campeão</h3>
                    <div class="plano-preco">
                        <span class="preco-valor">R$ 99</span>
                        <span class="preco-periodo">/mês</span>
                    </div>
                    <ul class="plano-beneficios">
                        <li>Todos os benefícios do Fanático</li>
                        <li>Ingressos VIP</li>
                        <li>Acesso ao vestiário</li>
                        <li>Jantar com comissão técnica</li>
                        <li>Viagem para jogos internacionais</li>
                    </ul>
                    <a href="#" class="plano-botao">Assinar Agora</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefícios Section -->
    <section class="beneficios" id="beneficios">
        <div class="container">
            <h2 class="section-title">Benefícios Exclusivos</h2>
            <div class="beneficios-grid">
                <div class="beneficio-card">
                    <div class="beneficio-icon">🏆</div>
                    <h3 class="beneficio-titulo">Experiências Únicas</h3>
                    <p class="beneficio-descricao">Viva momentos inesquecíveis com acesso exclusivo a treinos, jogos e eventos especiais da Seleção Brasileira.</p>
                </div>

                <div class="beneficio-card">
                    <div class="beneficio-icon">🎫</div>
                    <h3 class="beneficio-titulo">Ingressos Prioritários</h3>
                    <p class="beneficio-descricao">Garanta seus ingressos com desconto e prioridade para todos os jogos da Seleção, em casa e no exterior.</p>
                </div>

                <div class="beneficio-card">
                    <div class="beneficio-icon">👕</div>
                    <h3 class="beneficio-titulo">Produtos Exclusivos</h3>
                    <p class="beneficio-descricao">Receba produtos oficiais exclusivos para sócios, incluindo camisas limitadas e itens colecionáveis.</p>
                </div>

                <div class="beneficio-card">
                    <div class="beneficio-icon">📱</div>
                    <h3 class="beneficio-titulo">Conteúdo Digital</h3>
                    <p class="beneficio-descricao">Acesso a conteúdos exclusivos, bastidores, entrevistas e análises técnicas através do app oficial.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testemunhos Section -->
    <section class="testemunhos">
        <div class="container">
            <h2 class="section-title" style="color: var(--brazil-white);">O que dizem nossos sócios</h2>
            <div class="testemunhos-grid">
                <div class="testemunho-card">
                    <p class="testemunho-texto">"Ser sócio da Seleção mudou minha vida! Já assisti a 3 jogos no Maracanã e conheci o Neymar pessoalmente. Experiência incrível!"</p>
                    <div class="testemunho-autor">
                        <div class="autor-avatar">MR</div>
                        <div class="autor-info">
                            <h4>Maria Rodrigues</h4>
                            <p>Sócia há 2 anos</p>
                        </div>
                    </div>
                </div>

                <div class="testemunho-card">
                    <p class="testemunho-texto">"Os benefícios são reais! Desconto nos ingressos, produtos exclusivos e ainda participei de um treino da Seleção. Vale muito a pena!"</p>
                    <div class="testemunho-autor">
                        <div class="autor-avatar">JS</div>
                        <div class="autor-info">
                            <h4>João Silva</h4>
                            <p>Sócio há 1 ano</p>
                        </div>
                    </div>
                </div>

                <div class="testemunho-card">
                    <p class="testemunho-texto">"Como torcedor fanático, esse programa me aproximou ainda mais da Seleção. O app é fantástico e o atendimento é excepcional!"</p>
                    <div class="testemunho-autor">
                        <div class="autor-avatar">AL</div>
                        <div class="autor-info">
                            <h4>Ana Lima</h4>
                            <p>Sócia há 3 anos</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Final -->
    <section class="cta-final">
        <div class="container">
            <h2>Não perca mais tempo!</h2>
            <p>Junte-se a milhares de brasileiros apaixonados pela Seleção</p>
            <a href="#planos" class="cta-button">Seja Sócio Agora</a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer" id="contato">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Sócio Seleção</h3>
                    <p>O programa oficial de sócios da Seleção Brasileira de Futebol. Viva a paixão pelo futebol brasileiro!</p>
                </div>
                
                <div class="footer-section">
                    <h3>Links Rápidos</h3>
                    <ul>
                        <li><a href="#planos">Planos</a></li>
                        <li><a href="#beneficios">Benefícios</a></li>
                        <li><a href="#">Como Funciona</a></li>
                        <li><a href="#contato">Contato</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Suporte</h3>
                    <ul>
                        <li><a href="#">Central de Ajuda</a></li>
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Política de Privacidade</a></li>
                        <li><a href="#">Termos de Uso</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Contato</h3>
                    <ul>
                        <li>📧 contato@socioselecao.com.br</li>
                        <li>📱 (11) 9999-9999</li>
                        <li>📍 Rio de Janeiro, RJ</li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2024 Sócio Seleção. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
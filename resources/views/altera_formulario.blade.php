<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Notícia - Sócio Torcedor</title>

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
        }

        body {
            background: linear-gradient(135deg, #f0f9f0 0%, #e8f5e8 50%, #d4f4d4 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            padding-top: 20px;
        }

        .form-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .news-card {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
            border: 3px solid var(--brazil-yellow);
            overflow: hidden;
        }

        .card-header-custom {
            background: linear-gradient(135deg, var(--brazil-yellow) 0%, #e6c700 100%);
            color: var(--brazil-blue);
            border-bottom: 3px solid var(--brazil-green);
            padding: 1.5rem;
        }

        .form-label {
            font-weight: 600;
            color: var(--brazil-blue);
            margin-bottom: 0.5rem;
        }

        .form-control {
            border: 2px solid #e2e8f0;
            border-radius: 0.75rem;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--brazil-yellow);
            box-shadow: 0 0 0 0.2rem rgba(255, 223, 0, 0.25);
        }

        .btn-custom {
            background: linear-gradient(135deg, var(--brazil-yellow) 0%, #e6c700 100%);
            border: none;
            border-radius: 0.75rem;
            color: var(--brazil-blue);
            font-weight: 600;
            padding: 0.75rem 2rem;
            transition: all 0.3s ease;
        }

        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255, 223, 0, 0.4);
            background: linear-gradient(135deg, #e6c700 0%, #d4b500 100%);
            color: var(--brazil-blue);
        }

        .back-btn {
            background: linear-gradient(135deg, var(--brazil-blue) 0%, #001a5c 100%);
            color: white;
            text-decoration: none;
            padding: 0.5rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .back-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 39, 118, 0.3);
            color: white;
            text-decoration: none;
        }

        .form-section {
            margin-bottom: 1.5rem;
        }

        .form-section-title {
            color: var(--brazil-blue);
            font-weight: 700;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--brazil-yellow);
        }
    </style>
</head>
<body>
    <div class="container form-container">
        <!-- Botão Voltar -->
        <div class="mb-4">
            <a href="{{ route('noticias.index') }}" class="back-btn">
                <i class="bi bi-arrow-left"></i>
                Voltar para Notícias
            </a>
        </div>

        <div class="news-card">
            <div class="card-header-custom text-center">
                <h3 class="mb-0">
                    <i class="bi bi-pencil-fill me-2"></i>
                    Editar Notícia
                </h3>
                <p class="mb-0 mt-2">Atualize os dados da notícia</p>
            </div>
            
            <div class="card-body p-4">
                <form action="{{ route('alterar_formulario') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id" value="{{ $noticia->id }}">

                    <div class="form-section">
                        <h5 class="form-section-title">
                            <i class="bi bi-text-paragraph me-2"></i>
                            Informações Básicas
                        </h5>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="titulo" class="form-label">Título da Notícia</label>
                                    <input type="text" name="titulo" id="titulo" class="form-control"
                                        value="{{ $noticia->titulo }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="categoria" class="form-label">Categoria</label>
                                    <input type="text" name="categoria" id="categoria" class="form-control"
                                        value="{{ $noticia->categoria }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="autor" class="form-label">Nome do Jornalista</label>
                            <input type="text" name="autor" id="autor" class="form-control"
                                value="{{ $noticia->autor }}" required>
                        </div>
                    </div>

                    <div class="form-section">
                        <h5 class="form-section-title">
                            <i class="bi bi-file-text me-2"></i>
                            Conteúdo da Notícia
                        </h5>
                        
                        <div class="mb-3">
                            <label for="conteudo" class="form-label">Corpo da Notícia</label>
                            <textarea name="conteudo" id="conteudo" class="form-control" rows="8"
                                required>{{ $noticia->conteudo }}</textarea>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-custom btn-lg">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            Atualizar Notícia
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
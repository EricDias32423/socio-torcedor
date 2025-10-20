<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Excluir Notícia - Sócio Torcedor</title>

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
            border: 3px solid #dc3545;
            overflow: hidden;
        }

        .card-header-custom {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
            border-bottom: 3px solid var(--brazil-yellow);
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
            background-color: #f8f9fa;
            color: #495057;
        }

        .form-control:disabled {
            background-color: #f8f9fa;
            color: #6c757d;
        }

        .btn-custom {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            border: none;
            border-radius: 0.75rem;
            color: white;
            font-weight: 600;
            padding: 0.75rem 2rem;
            transition: all 0.3s ease;
        }

        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(220, 53, 69, 0.4);
            background: linear-gradient(135deg, #c82333 0%, #a71e2a 100%);
        }

        .back-btn {
            background: linear-gradient(135deg, var(--brazil-green) 0%, #007a2f 100%);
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
            box-shadow: 0 4px 12px rgba(0, 151, 57, 0.3);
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
            border-bottom: 2px solid #dc3545;
        }

        .warning-alert {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            border: 2px solid #ffc107;
            border-radius: 0.75rem;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .news-content {
            background: #f8f9fa;
            border-radius: 0.75rem;
            padding: 1rem;
            border-left: 4px solid #dc3545;
            white-space: pre-wrap;
            line-height: 1.6;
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
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    Excluir Notícia
                </h3>
                <p class="mb-0 mt-2">Confirme a exclusão desta notícia</p>
            </div>
            
            <div class="card-body p-4">
                <div class="warning-alert">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-exclamation-triangle-fill text-warning me-3" style="font-size: 2rem;"></i>
                        <div>
                            <h5 class="text-warning mb-2">Atenção!</h5>
                            <p class="mb-0">Esta ação não pode ser desfeita. A notícia será permanentemente excluída do sistema.</p>
                        </div>
                    </div>
                </div>

                <form action="{{ route('apaga_formulario') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id" value="{{ $noticia->id }}">

                    <div class="form-section">
                        <h5 class="form-section-title">
                            <i class="bi bi-text-paragraph me-2"></i>
                            Informações da Notícia
                        </h5>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="titulo" class="form-label">Título da Notícia</label>
                                    <input type="text" value="{{ $noticia->titulo }}" class="form-control" disabled>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="categoria" class="form-label">Categoria</label>
                                    <input type="text" value="{{ $noticia->categoria }}" class="form-control" disabled>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="autor" class="form-label">Nome do Jornalista</label>
                            <input type="text" value="{{ $noticia->autor }}" class="form-control" disabled>
                        </div>
                    </div>

                    <div class="form-section">
                        <h5 class="form-section-title">
                            <i class="bi bi-file-text me-2"></i>
                            Conteúdo da Notícia
                        </h5>
                        
                        <div class="mb-3">
                            <label class="form-label">Corpo da Notícia</label>
                            <div class="news-content">
                                {{ $noticia->conteudo }}
                            </div>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-custom btn-lg" onclick="return confirm('Tem certeza que deseja excluir esta notícia? Esta ação não pode ser desfeita.')">
                            <i class="bi bi-trash-fill me-2"></i>
                            Confirmar Exclusão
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
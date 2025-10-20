<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - São Paulo FC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Oswald&display=swap" rel="stylesheet">

    <style>
        body {
           margin: 0;
            height: 100vh;
            background: linear-gradient(135deg, #5d7ee8 0%, #fffb00 100%);
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Oswald', sans-serif;
        }

        .stripe {
            position: absolute;
            left: 0;
            width: 100%;
            height: 60px;
        }

        .stripe.yellow {
            background: linear-gradient(45deg, #c4c705, #c4c705,  #c4c705);
            top: calc(50% - 66px);
        }

        .stripe.dark-yellow {
            background-color: #c4c705;
            top: calc(50% + 6px);
        }

        .card {
            max-width: 400px;
            width: 100%;
            border: none;
            background-color: #ffffff;
            z-index: 1;
            box-shadow: 0 4px 6px rgba(218, 165, 32, 0.1);
        }

        .form-check-input:checked {
            background-color: #c4c705;
            border-color:  #c4c705;
        }

        .text-yellow {
            color: #c4c705 !important;
        }

        .text-light-yellow {
            color: #c4c705 !important;
        }

        .btn-yellow {
            background-color: rgb(202, 199, 0);
            border-color: #c4c705;

            color: white;
        }

        .btn-yellow:hover {
            border-color: #c4c705;
            border-color: #c4c705;
            color: rgb(0, 0, 0);
        }

        .form-control:focus {
            border-color: #c4c705;
            box-shadow: 0 0 0 0.2rem rgba(218, 165, 32, 0.25);
        }
    </style>
</head>
<body>
   

    <div class="card shadow p-4">
        <div class="text-center mb-3">
            <img src="Socio torcedor cbf.png"  style="width: 90px;">
            <h4 class="text-yellow mt-2">Bem Vindo!</h4>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label text-yellow">Email</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Digite seu email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label text-yellow">Senha</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Digite sua senha" required>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="remember" name="remember">
                <label class="form-check-label text-yellow" for="remember">
                    Salvar conta
                </label>
            </div>
            <button type="submit" class="btn btn-yellow w-100">Entrar</button>

            <div class="text-center mt-3">
                <a href="{{ route('register') }}" class="text-yellow">Não tem uma conta? Criar uma</a>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
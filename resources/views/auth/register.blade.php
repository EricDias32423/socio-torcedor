<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Cadastro</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous"/>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link href="https://fonts.googleapis.com/css2?family=Oswald&display=swap" rel="stylesheet">

</head>

<body class="bg-white text-white">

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

    .stripe.red {
      background-color: #c4c705;
      top: calc(50% - 66px);
    }

    .stripe.black {
      background-color: #c4c705;
      top: calc(50% + 6px);
    }

    .card {
      max-width: 900px;
      width: 100%;
      border: none;
      background-color: #ffffff;
      z-index: 1;
    }

    .form-label {
      color: #c4c705;
      font-weight: 500;
    }

    .form-check-label {
      color: #c4c705;
    }

    .btn-custom {
      background-color: #c4c705;
      color: white;
      font-weight: bold;
      border: none;
      transition: 0.3s ease;
    }

    .btn-custom:hover {
      background-color: #c4c705;
    }

    .form-check-input:checked {
      background-color: #c4c705;
      border-color: #c4c705;
    }

    .header-logo {
      height: 50px;
    }

   
    .form-select option:hover {
      background-color: #c4c705;
      color: #ffffff;
    }

  </style>
  <style>
  body {
    font-family: 'Oswald', sans-serif;
  }
</style>

 
</head>
<body>

 

  <div class="card shadow p-2">
    <div class="text-center mb-4">
      <img src="Socio torcedor cbf.png" alt="SPFC" style="width: 80px;">
      <h4 class="text-danger mt-2" style="color: #c4c705 !important;">Se Torne Um Sócio Torcedor</h4>
    </div>

    <form method="POST" action="{{ route('register') }}" class="row g-3 needs-validation" novalidate>
      @csrf
      <div class="col-md-6">
        <label for="name" class="form-label">Nome completo</label>
        <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required autofocus>
        @error('name')
          <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>
      <div class="col-md-6">
        <label for="data_nascimento" class="form-label">Data de nascimento</label>
        <input type="date" class="form-control" id="data_nascimento" name="data_nascimento" value="{{ old('data_nascimento') }}" required>
        @error('data_nascimento')
          <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>
      <div class="col-md-6">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
        @error('email')
          <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>
      <div class="col-md-6">
        <label for="cpf" class="form-label">CPF</label>
        <input type="text" class="form-control" id="cpf" name="cpf" value="{{ old('cpf') }}" required>
        @error('cpf')
          <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>
      <div class="col-md-6">
        <label for="estado" class="form-label">Estado</label>
        <select class="form-select" id="estado" name="estado" required>
          <option selected disabled value="">Selecionar...</option>
          <option value="Acre" {{ old('estado') == 'Acre' ? 'selected' : '' }}>Acre</option>
          <option value="Alagoas" {{ old('estado') == 'Alagoas' ? 'selected' : '' }}>Alagoas</option>
          <option value="Amapá" {{ old('estado') == 'Amapá' ? 'selected' : '' }}>Amapá</option>
          <option value="Amazonas" {{ old('estado') == 'Amazonas' ? 'selected' : '' }}>Amazonas</option>
          <option value="Bahia" {{ old('estado') == 'Bahia' ? 'selected' : '' }}>Bahia</option>
          <option value="Ceará" {{ old('estado') == 'Ceará' ? 'selected' : '' }}>Ceará</option>
          <option value="Distrito Federal" {{ old('estado') == 'Distrito Federal' ? 'selected' : '' }}>Distrito Federal</option>
          <option value="Espírito Santo" {{ old('estado') == 'Espírito Santo' ? 'selected' : '' }}>Espírito Santo</option>
          <option value="Goiás" {{ old('estado') == 'Goiás' ? 'selected' : '' }}>Goiás</option>
          <option value="Maranhão" {{ old('estado') == 'Maranhão' ? 'selected' : '' }}>Maranhão</option>
          <option value="Mato Grosso" {{ old('estado') == 'Mato Grosso' ? 'selected' : '' }}>Mato Grosso</option>
          <option value="Mato Grosso do Sul" {{ old('estado') == 'Mato Grosso do Sul' ? 'selected' : '' }}>Mato Grosso do Sul</option>
          <option value="Minas Gerais" {{ old('estado') == 'Minas Gerais' ? 'selected' : '' }}>Minas Gerais</option>
          <option value="Pará" {{ old('estado') == 'Pará' ? 'selected' : '' }}>Pará</option>
          <option value="Paraíba" {{ old('estado') == 'Paraíba' ? 'selected' : '' }}>Paraíba</option>
          <option value="Paraná" {{ old('estado') == 'Paraná' ? 'selected' : '' }}>Paraná</option>
          <option value="Pernambuco" {{ old('estado') == 'Pernambuco' ? 'selected' : '' }}>Pernambuco</option>
          <option value="Piauí" {{ old('estado') == 'Piauí' ? 'selected' : '' }}>Piauí</option>
          <option value="Rio de Janeiro" {{ old('estado') == 'Rio de Janeiro' ? 'selected' : '' }}>Rio de Janeiro</option>
          <option value="Rio Grande do Norte" {{ old('estado') == 'Rio Grande do Norte' ? 'selected' : '' }}>Rio Grande do Norte</option>
          <option value="Rio Grande do Sul" {{ old('estado') == 'Rio Grande do Sul' ? 'selected' : '' }}>Rio Grande do Sul</option>
          <option value="Rondônia" {{ old('estado') == 'Rondônia' ? 'selected' : '' }}>Rondônia</option>
          <option value="Roraima" {{ old('estado') == 'Roraima' ? 'selected' : '' }}>Roraima</option>
          <option value="Santa Catarina" {{ old('estado') == 'Santa Catarina' ? 'selected' : '' }}>Santa Catarina</option>
          <option value="São Paulo" {{ old('estado') == 'São Paulo' ? 'selected' : '' }}>São Paulo</option>
          <option value="Sergipe" {{ old('estado') == 'Sergipe' ? 'selected' : '' }}>Sergipe</option>
          <option value="Tocantins" {{ old('estado') == 'Tocantins' ? 'selected' : '' }}>Tocantins</option>
        </select>
        @error('estado')
          <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>
      <div class="col-md-6">
        <label for="password" class="form-label">Senha</label>
        <input type="password" class="form-control" id="password" name="password" placeholder="Senha" required>
        @error('password')
          <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>
      <div class="col-md-6">
        <label for="password_confirmation" class="form-label">Confirmar Senha</label>
        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Confirmar Senha" required>
        @error('password_confirmation')
          <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>
      <div class="col-12">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" id="termos" name="termos" required>
          <label class="form-check-label" for="termos">
            Concordo com os termos de segurança.
          </label>
          @error('termos')
            <div class="text-danger mt-1">{{ $message }}</div>
          @enderror
        </div>
      </div>
      <div class="col-12 d-flex justify-content-center">
        <button class="btn btn-custom px-5" type="submit">Finalizar cadastro</button>
      </div>
      <div class="text-center mt-3">
        <a href="{{ route('login') }}" class="text-danger" style="color: #c4c705 !important;">Já tem conta? Faça Login</a>
      </div>
    </form>
  </div>

  <a id="link-redirect" href="{{ route('inicio') }}" style="display: none;"></a>

  <script>
    const form = document.getElementById("formulario");

    form.addEventListener("submit", function (e) {
      e.preventDefault();

      const swalWithBootstrapButtons = Swal.mixin({
        customClass: {
          confirmButton: "btn btn-black me-2",
          cancelButton: "btn btn-danger"
        },
        buttonsStyling: false
      });

      swalWithBootstrapButtons.fire({
        title: "Você tem certeza?",
        text: "Seus dados serão salvos",
        icon: "",
        showCancelButton: true,
        confirmButtonText: "Sim, enviar!",
        cancelButtonText: "Não, cancelar!",
        reverseButtons: true
      }).then((result) => {
        if (result.isConfirmed) {
          // Submeter o formulário normalmente após confirmação
          form.submit();
        } else if (result.dismiss === Swal.DismissReason.cancel) {
          swalWithBootstrapButtons.fire({
            title: "Cancelado",
            text: "Seu cadastro não foi enviado.",
            icon: "error"
          });
        }
      });
    });
  </script>

</body>
</html>
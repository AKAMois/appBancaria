<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AppBancària</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #1b4332; min-height: 100vh; display: flex; align-items: center; }
        .card { border: none; border-radius: 8px; }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center align-items-center g-5">

        {{-- Descripció de l'aplicació --}}
        <div class="col-md-5 text-white">
            <h1 class="fw-bold mb-3">AppBancària</h1>
            <p class="mb-4" style="opacity:0.85;">
                Gestiona els teus comptes bancaris, consulta els teus moviments
                i envia diners als teus contactes amb Bizum.
            </p>
            <ul class="list-unstyled" style="opacity:0.8;">
                <li class="mb-2">Consulta el teu saldo</li>
                <li class="mb-2">Historial de moviments</li>
                <li class="mb-2">Envia i rep Bizums</li>
            </ul>
        </div>

        {{-- Formulari d'inici de sessió --}}
        <div class="col-md-4">
            <div class="card shadow p-4">
                <h4 class="mb-4 fw-bold">Iniciar sessió</h4>

                @if(session('status'))
                    <div class="alert alert-success small">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Correu electrònic</label>
                        <input type="email" name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}" required autofocus>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Contrasenya</label>
                        <input type="password" name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <button type="submit" class="btn w-100 text-white" style="background-color:#1b4332;">
                        Entrar
                    </button>
                </form>

                <hr>
                <p class="text-center text-muted small mb-2">Encara no tens compte?</p>
                <a href="{{ route('register') }}" class="btn btn-outline-secondary w-100">
                    Registrar-se
                </a>
            </div>
        </div>

    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

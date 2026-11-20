<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'AppBancària') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Colors principals: verd fosc, negre i blanc */
        :root {
            --verd: #1d4ed8;
            --verd-clar: #40916c;
        }
        body { background-color: #f8f9fa; }
        .navbar-app { background-color: var(--verd); }
        .navbar-app .nav-link, .navbar-app .navbar-brand { color: #fff; }
        .navbar-app .nav-link:hover { color: #d8f3dc; }
        .navbar-app .nav-link.active { color: #d8f3dc; font-weight: bold; border-bottom: 2px solid #d8f3dc; }
        .btn-verd { background-color: var(--verd); color: #fff; border: none; }
        .btn-verd:hover { background-color: var(--verd-clar); color: #fff; }
        .capçalera { background-color: var(--verd); color: #fff; padding: 12px 0; margin-bottom: 24px; }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    {{-- Barra de navegació --}}
    @include('layouts.navigation')

    {{-- Capçalera de pàgina (si n'hi ha) --}}
    @isset($header)
        <div class="capçalera">
            <div class="container">{{ $header }}</div>
        </div>
    @endisset

    {{-- Contingut principal --}}
    <main class="container pb-5">
        {{ $slot }}
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

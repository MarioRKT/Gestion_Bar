<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Connexion') | {{ config('app.name') }}</title>

    {{-- Bootstrap 5 via CDN (remplacez par votre propre CSS si besoin) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <main class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-12 col-sm-10 col-md-7 col-lg-5">

                <h1 class="h4 text-center mb-4">{{ config('app.name', 'Gestion commerciale') }}</h1>

                <div class="card shadow-sm">
                    <div class="card-body p-4">

                        {{-- Message de succès (lien envoyé, mot de passe réinitialisé...) --}}
                        @if (session('status'))
                            <div class="alert alert-success">{{ session('status') }}</div>
                        @endif

                        @yield('content')
                    </div>
                </div>

            </div>
        </div>
    </main>
</body>
</html>

@extends('layouts.auth')

@section('title', 'Mot de passe oublié')

@section('content')
    <h2 class="h5 mb-3">Mot de passe oublié</h2>

    <p class="text-muted small mb-4">
        Indiquez votre adresse email : vous recevrez un lien pour choisir un nouveau mot de passe.
    </p>

    {{-- POST /forgot-password, géré par Fortify --}}
    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Adresse email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   required autofocus autocomplete="username">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary w-100">Envoyer le lien</button>
    </form>

    <p class="text-center mt-3 small">
        <a href="{{ route('login') }}">Retour à la connexion</a>
    </p>
@endsection

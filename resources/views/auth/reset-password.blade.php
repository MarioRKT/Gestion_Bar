@extends('layouts.auth')

@section('title', 'Nouveau mot de passe')

@section('content')
    <h2 class="h5 mb-4">Choisir un nouveau mot de passe</h2>

    {{-- POST /reset-password, géré par Fortify --}}
    <form method="POST" action="{{ route('password.update') }}">
        @csrf

        {{-- Le token vient du lien reçu par email : il est obligatoire --}}
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="mb-3">
            <label for="email" class="form-label">Adresse email</label>
            <input type="email" id="email" name="email"
                   value="{{ old('email', $request->email) }}"
                   class="form-control @error('email') is-invalid @enderror"
                   required autocomplete="username">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Nouveau mot de passe</label>
            <input type="password" id="password" name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   required autofocus autocomplete="new-password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
            <input type="password" id="password_confirmation" name="password_confirmation"
                   class="form-control" required autocomplete="new-password">
        </div>

        <button type="submit" class="btn btn-primary w-100">Réinitialiser le mot de passe</button>
    </form>
@endsection

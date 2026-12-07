@extends('admin.base')

@section('title', 'Nouvelle contenance')
@section('page-title', 'Nouvelle contenance')

@section('content')
<div class="breadcrumbs text-sm mb-4">
    <ul>
        <li><a href="#">Administration</a></li>
        <li><a href="{{ route('admin.contenances.index') }}">Contenances</a></li>
        <li>Nouvelle</li>
    </ul>
</div>

<div class="card bg-base-100 shadow-sm max-w-xl">
    <div class="card-body">
        <h2 class="card-title mb-2">Créer une contenance</h2>

        <form method="POST" action="{{ route('admin.contenances.store') }}">
            @csrf

            <fieldset class="fieldset">
                <legend class="fieldset-legend">Contenance</legend>
                <input type="text" name="contenance" value="{{ old('contenance') }}"
                       class="input w-full @error('contenance') input-error @enderror"
                       placeholder="Ex : 25 cl, 33 cl, 50 cl, 70 cl, 1 L" autofocus>
                @error('contenance')
                    <p class="label text-error">{{ $message }}</p>
                @enderror
            </fieldset>

            <div class="card-actions justify-end mt-6">
                <a href="{{ route('admin.contenances.index') }}" class="btn btn-ghost">Annuler</a>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>
</div>
@endsection

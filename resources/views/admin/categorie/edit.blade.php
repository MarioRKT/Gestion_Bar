@extends('admin.base')

@section('title', 'Modifier une catégorie')
@section('page-title', 'Modifier une catégorie')

@section('content')
<div class="breadcrumbs text-sm mb-4">
    <ul>
        <li><a href="#">Administration</a></li>
        <li><a href="{{ route('admin.categories.index') }}">Catégories</a></li>
        <li>Modifier</li>
    </ul>
</div>

<div class="card bg-base-100 shadow-sm max-w-xl">
    <div class="card-body">
        <h2 class="card-title mb-2">Modifier « {{ $categorie->nom }} »</h2>

        <form method="POST" action="{{ route('admin.categories.update', $categorie->id) }}">
            @csrf
            @method('PUT')

            <fieldset class="fieldset">
                <legend class="fieldset-legend">Nom de la catégorie</legend>
                {{-- old('nom', $categorie->nom) : garde la saisie en cas d'erreur, sinon affiche la valeur actuelle --}}
                <input type="text" name="nom" value="{{ old('nom', $categorie->nom) }}"
                       class="input w-full @error('nom') input-error @enderror" autofocus>
                @error('nom')
                    <p class="label text-error">{{ $message }}</p>
                @enderror
            </fieldset>

            <div class="card-actions justify-end mt-6">
                <a href="{{ route('admin.categories.index') }}" class="btn btn-ghost">Annuler</a>
                <button type="submit" class="btn btn-warning">Mettre à jour</button>
            </div>
        </form>
    </div>
</div>
@endsection

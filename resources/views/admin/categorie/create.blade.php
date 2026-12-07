@extends('admin.base')

@section('title', 'Nouvelle catégorie')
@section('page-title', 'Nouvelle catégorie')

@section('content')
<div class="breadcrumbs text-sm mb-4">
    <ul>
        <li><a href="#">Administration</a></li>
        <li><a href="{{ route('admin.categories.index') }}">Catégories</a></li>
        <li>Nouvelle</li>
    </ul>
</div>

<div class="card bg-base-100 shadow-sm max-w-xl">
    <div class="card-body">
        <h2 class="card-title mb-2">Créer une catégorie</h2>

        <form method="POST" action="{{ route('admin.categories.store') }}">
            @csrf

            <fieldset class="fieldset">
                <legend class="fieldset-legend">Nom de la catégorie</legend>
                <input type="text" name="nom" value="{{ old('nom') }}"
                       class="input w-full @error('nom') input-error @enderror"
                       placeholder="Ex : Bières, Cocktails, Softs..." autofocus>
                @error('nom')
                    <p class="label text-error">{{ $message }}</p>
                @enderror
            </fieldset>

            <div class="card-actions justify-end mt-6">
                <a href="{{ route('admin.categories.index') }}" class="btn btn-ghost">Annuler</a>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>
</div>
@endsection

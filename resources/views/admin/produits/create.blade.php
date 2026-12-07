@extends('admin.base')

@section('title', 'Nouveau produit')
@section('page-title', 'Nouveau produit')

@section('content')
<div class="breadcrumbs text-sm mb-4">
    <ul>
        <li><a href="#">Administration</a></li>
        <li><a href="{{ route('admin.produits.index') }}">Produits</a></li>
        <li>Nouveau</li>
    </ul>
</div>

{{-- Un produit a besoin d'une catégorie et d'une contenance : on prévient si l'une des listes est vide --}}
@if ($categories->isEmpty() || $contenances->isEmpty())
    <div role="alert" class="alert alert-warning mb-4 max-w-xl">
        <span>
            Avant de créer un produit, ajoutez au moins
            @if ($categories->isEmpty()) une <a href="{{ route('admin.categories.create') }}" class="link">catégorie</a> @endif
            @if ($categories->isEmpty() && $contenances->isEmpty()) et @endif
            @if ($contenances->isEmpty()) une <a href="{{ route('admin.contenances.create') }}" class="link">contenance</a> @endif.
        </span>
    </div>
@endif

<div class="card bg-base-100 shadow-sm max-w-xl">
    <div class="card-body">
        <h2 class="card-title mb-2">Créer un produit</h2>

        <form method="POST" action="{{ route('admin.produits.store') }}">
            @csrf

            {{-- Nom --}}
            <fieldset class="fieldset">
                <legend class="fieldset-legend">Nom du produit</legend>
                <input type="text" name="nom" value="{{ old('nom') }}"
                       class="input w-full @error('nom') input-error @enderror"
                       placeholder="Ex : Heineken, Coca-Cola, Mojito..." autofocus>
                @error('nom')
                    <p class="label text-error">{{ $message }}</p>
                @enderror
            </fieldset>

            {{-- Catégorie --}}
            <fieldset class="fieldset">
                <legend class="fieldset-legend">Catégorie</legend>
                <select name="categorie_id" class="select w-full @error('categorie_id') select-error @enderror">
                    <option value="" disabled {{ old('categorie_id') ? '' : 'selected' }}>Choisir une catégorie</option>
                    @foreach ($categories as $categorie)
                        <option value="{{ $categorie->id }}" @selected(old('categorie_id') == $categorie->id)>
                            {{ $categorie->nom }}
                        </option>
                    @endforeach
                </select>
                @error('categorie_id')
                    <p class="label text-error">{{ $message }}</p>
                @enderror
            </fieldset>

            {{-- Contenance --}}
            <fieldset class="fieldset">
                <legend class="fieldset-legend">Contenance</legend>
                <select name="contenance_id" class="select w-full @error('contenance_id') select-error @enderror">
                    <option value="" disabled {{ old('contenance_id') ? '' : 'selected' }}>Choisir une contenance</option>
                    @foreach ($contenances as $contenance)
                        <option value="{{ $contenance->id }}" @selected(old('contenance_id') == $contenance->id)>
                            {{ $contenance->contenance }}
                        </option>
                    @endforeach
                </select>
                @error('contenance_id')
                    <p class="label text-error">{{ $message }}</p>
                @enderror
            </fieldset>

            {{-- Prix unitaire --}}
            <fieldset class="fieldset">
                <legend class="fieldset-legend">Prix unitaire</legend>
                <input type="number" name="prix_unitaire" value="{{ old('prix_unitaire') }}"
                       step="0.01" min="0"
                       class="input w-full @error('prix_unitaire') input-error @enderror"
                       placeholder="Ex : 1500">
                @error('prix_unitaire')
                    <p class="label text-error">{{ $message }}</p>
                @enderror
            </fieldset>

            <div class="card-actions justify-end mt-6">
                <a href="{{ route('admin.produits.index') }}" class="btn btn-ghost">Annuler</a>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>
</div>
@endsection

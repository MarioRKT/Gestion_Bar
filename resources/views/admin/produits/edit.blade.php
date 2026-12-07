@extends('admin.base')

@section('title', 'Modifier un produit')
@section('page-title', 'Modifier un produit')

@section('content')
<div class="breadcrumbs text-sm mb-4">
    <ul>
        <li><a href="#">Administration</a></li>
        <li><a href="{{ route('admin.produits.index') }}">Produits</a></li>
        <li>Modifier</li>
    </ul>
</div>

<div class="card bg-base-100 shadow-sm max-w-xl">
    <div class="card-body">
        <h2 class="card-title mb-2">Modifier « {{ $produit->nom }} »</h2>

        <form method="POST" action="{{ route('admin.produits.update', $produit->id) }}">
            @csrf
            @method('PUT')

            {{-- old('champ', valeur actuelle) : garde la saisie en cas d'erreur, sinon affiche la valeur en base --}}

            {{-- Nom --}}
            <fieldset class="fieldset">
                <legend class="fieldset-legend">Nom du produit</legend>
                <input type="text" name="nom" value="{{ old('nom', $produit->nom) }}"
                       class="input w-full @error('nom') input-error @enderror" autofocus>
                @error('nom')
                    <p class="label text-error">{{ $message }}</p>
                @enderror
            </fieldset>

            {{-- Catégorie --}}
            <fieldset class="fieldset">
                <legend class="fieldset-legend">Catégorie</legend>
                <select name="categorie_id" class="select w-full @error('categorie_id') select-error @enderror">
                    @foreach ($categories as $categorie)
                        <option value="{{ $categorie->id }}"
                                @selected(old('categorie_id', $produit->categorie_id) == $categorie->id)>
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
                    @foreach ($contenances as $contenance)
                        <option value="{{ $contenance->id }}"
                                @selected(old('contenance_id', $produit->contenance_id) == $contenance->id)>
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
                <input type="number" name="prix_unitaire" value="{{ old('prix_unitaire', $produit->prix_unitaire) }}"
                       step="0.01" min="0"
                       class="input w-full @error('prix_unitaire') input-error @enderror">
                @error('prix_unitaire')
                    <p class="label text-error">{{ $message }}</p>
                @enderror
            </fieldset>

            <div class="card-actions justify-end mt-6">
                <a href="{{ route('admin.produits.index') }}" class="btn btn-ghost">Annuler</a>
                <button type="submit" class="btn btn-warning">Mettre à jour</button>
            </div>
        </form>
    </div>
</div>
@endsection

@extends('admin.base')

@section('title', $produit->nom)
@section('page-title', 'Détail du produit')

@section('content')
<div class="breadcrumbs text-sm mb-4">
    <ul>
        <li><a href="#">Administration</a></li>
        <li><a href="{{ route('admin.produits.index') }}">Produits</a></li>
        <li>{{ $produit->nom }}</li>
    </ul>
</div>

<div class="card bg-base-100 shadow-sm max-w-xl">
    <div class="card-body">
        <h2 class="card-title text-2xl">
            {{ $produit->nom }}
            <span class="badge badge-ghost">{{ $produit->contenance->contenance }}</span>
        </h2>

        <div class="stats stats-vertical sm:stats-horizontal shadow-sm mt-2">
            <div class="stat">
                <div class="stat-title">Prix unitaire</div>
                <div class="stat-value text-primary">{{ number_format($produit->prix_unitaire, 2, ',', ' ') }}</div>
            </div>
            <div class="stat">
                <div class="stat-title">Catégorie</div>
                <div class="stat-value text-lg">
                    <a href="{{ route('admin.categories.show', $produit->categorie_id) }}" class="link link-hover">
                        {{ $produit->categorie->nom }}
                    </a>
                </div>
            </div>
        </div>

        <ul class="list mt-2">
            <li class="list-row">
                <span class="font-semibold w-32">Identifiant</span>
                <span>#{{ $produit->id }}</span>
            </li>
            <li class="list-row">
                <span class="font-semibold w-32">Créé le</span>
                <span>{{ $produit->created_at->format('d/m/Y à H:i') }}</span>
            </li>
            <li class="list-row">
                <span class="font-semibold w-32">Modifié le</span>
                <span>{{ $produit->updated_at->format('d/m/Y à H:i') }}</span>
            </li>
        </ul>

        <div class="card-actions justify-end mt-4">
            <a href="{{ route('admin.produits.index') }}" class="btn btn-ghost">Retour à la liste</a>
            <a href="{{ route('admin.produits.edit', $produit->id) }}" class="btn btn-warning">Modifier</a>
        </div>
    </div>
</div>
@endsection

@extends('admin.base')

@section('title', $categorie->nom)
@section('page-title', 'Détail de la catégorie')

@section('content')
<div class="breadcrumbs text-sm mb-4">
    <ul>
        <li><a href="#">Administration</a></li>
        <li><a href="{{ route('admin.categories.index') }}">Catégories</a></li>
        <li>{{ $categorie->nom }}</li>
    </ul>
</div>

<div class="card bg-base-100 shadow-sm max-w-xl">
    <div class="card-body">
        <h2 class="card-title text-2xl">{{ $categorie->nom }}</h2>

        <ul class="list mt-2">
            <li class="list-row">
                <span class="font-semibold w-32">Identifiant</span>
                <span>#{{ $categorie->id }}</span>
            </li>
            <li class="list-row">
                <span class="font-semibold w-32">Créée le</span>
                <span>{{ $categorie->created_at->format('d/m/Y à H:i') }}</span>
            </li>
            <li class="list-row">
                <span class="font-semibold w-32">Modifiée le</span>
                <span>{{ $categorie->updated_at->format('d/m/Y à H:i') }}</span>
            </li>
        </ul>

        <div class="card-actions justify-end mt-4">
            <a href="{{ route('admin.categories.index') }}" class="btn btn-ghost">Retour à la liste</a>
            <a href="{{ route('admin.categories.edit', $categorie->id) }}" class="btn btn-warning">Modifier</a>
        </div>
    </div>
</div>
@endsection

@extends('admin.base')

@section('title', 'Produits')
@section('page-title', 'Produits')

@section('content')
<div class="breadcrumbs text-sm mb-4">
    <ul>
        <li><a href="#">Administration</a></li>
        <li>Produits</li>
    </ul>
</div>

<div class="card bg-base-100 shadow-sm">
    <div class="card-body">

        <div class="flex items-center justify-between mb-4">
            <h2 class="card-title">
                Liste des produits
                <span class="badge badge-primary">{{ $produits->count() }}</span>
            </h2>

            <a href="{{ route('admin.produits.create') }}" class="btn btn-primary">
                + Nouveau produit
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="table table-zebra">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Catégorie</th>
                        <th>Contenance</th>
                        <th class="text-right">Prix unitaire</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($produits as $produit)
                        <tr class="hover:bg-base-200">
                            <td class="font-medium">{{ $produit->nom }}</td>

                            {{-- Grâce à la relation belongsTo, on accède directement à la catégorie --}}
                            <td><span class="badge badge-accent badge-soft">{{ $produit->categorie->nom }}</span></td>
                            <td><span class="badge badge-ghost">{{ $produit->contenance->contenance }}</span></td>

                            <td class="text-right font-mono">{{ number_format($produit->prix_unitaire, 2, ',', ' ') }} Ar</td>
                            <td>
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.produits.show', $produit->id) }}" class="btn btn-sm btn-info btn-soft">
                                        Voir
                                    </a>
                                    <a href="{{ route('admin.produits.edit', $produit->id) }}" class="btn btn-sm btn-warning btn-soft">
                                        Modifier
                                    </a>
                                    <button type="button" class="btn btn-sm btn-error btn-soft"
                                            onclick="document.getElementById('modal_delete_{{ $produit->id }}').showModal()">
                                        Supprimer
                                    </button>
                                </div>

                                {{-- Modale daisyUI de confirmation de suppression --}}
                                <dialog id="modal_delete_{{ $produit->id }}" class="modal">
                                    <div class="modal-box">
                                        <h3 class="text-lg font-bold">Supprimer le produit ?</h3>
                                        <p class="py-4">
                                            Voulez-vous vraiment supprimer
                                            <strong>{{ $produit->nom }} ({{ $produit->contenance->contenance }})</strong> ?
                                            Cette action est définitive.
                                        </p>
                                        <div class="modal-action">
                                            <form method="dialog">
                                                <button class="btn">Annuler</button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.produits.destroy', $produit->id) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-error">Oui, supprimer</button>
                                            </form>
                                        </div>
                                    </div>
                                    <form method="dialog" class="modal-backdrop">
                                        <button>Fermer</button>
                                    </form>
                                </dialog>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div role="alert" class="alert alert-info alert-soft">
                                    <span>Aucun produit pour le moment. Cliquez sur « Nouveau produit » pour commencer.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

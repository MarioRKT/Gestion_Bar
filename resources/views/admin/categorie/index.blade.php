@extends('admin.base')

@section('title', 'Catégories')
@section('page-title', 'Catégories')

@section('content')
<div class="breadcrumbs text-sm mb-4">
    <ul>
        <li><a href="#">Administration</a></li>
        <li>Catégories</li>
    </ul>
</div>

<div class="card bg-base-100 shadow-sm">
    <div class="card-body">

        <div class="flex items-center justify-between mb-4">
            <h2 class="card-title">
                Liste des catégories
                <span class="badge badge-primary">{{ $categories->count() }}</span>
            </h2>

            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
                + Nouvelle catégorie
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="table table-zebra">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Créée le</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $categorie)
                        <tr class="hover:bg-base-200">
                            <td class="font-medium">{{ $categorie->nom }}</td>
                            <td>{{ $categorie->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.categories.show', $categorie->id) }}" class="btn btn-sm btn-info btn-soft">
                                        Voir
                                    </a>
                                    <a href="{{ route('admin.categories.edit', $categorie->id) }}" class="btn btn-sm btn-warning btn-soft">
                                        Modifier
                                    </a>
                                    <button type="button" class="btn btn-sm btn-error btn-soft"
                                            onclick="document.getElementById('modal_delete_{{ $categorie->id }}').showModal()">
                                        Supprimer
                                    </button>
                                </div>

                                {{-- Modale daisyUI de confirmation de suppression --}}
                                <dialog id="modal_delete_{{ $categorie->id }}" class="modal">
                                    <div class="modal-box">
                                        <h3 class="text-lg font-bold">Supprimer la catégorie ?</h3>
                                        <p class="py-4">
                                            Voulez-vous vraiment supprimer <strong>{{ $categorie->nom }}</strong> ?
                                            Cette action est définitive.
                                        </p>
                                        <div class="modal-action">
                                            <form method="dialog">
                                                <button class="btn">Annuler</button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.categories.destroy', $categorie->id) }}">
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
                            <td colspan="4">
                                <div role="alert" class="alert alert-info alert-soft">
                                    <span>Aucune catégorie pour le moment. Cliquez sur « Nouvelle catégorie » pour commencer.</span>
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

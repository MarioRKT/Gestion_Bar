@extends('admin.base')

@section('title', 'Contenances')
@section('page-title', 'Contenances')

@section('content')
<div class="breadcrumbs text-sm mb-4">
    <ul>
        <li><a href="#">Administration</a></li>
        <li>Contenances</li>
    </ul>
</div>

<div class="card bg-base-100 shadow-sm">
    <div class="card-body">

        <div class="flex items-center justify-between mb-4">
            <h2 class="card-title">
                Liste des contenances
                <span class="badge badge-primary">{{ $contenances->count() }}</span>
            </h2>

            <a href="{{ route('admin.contenances.create') }}" class="btn btn-primary">
                + Nouvelle contenance
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="table table-zebra">
                <thead>
                    <tr>
                        <th>Contenance</th>
                        <th>Créée le</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($contenances as $contenance)
                        <tr class="hover:bg-base-200">
                            <td class="font-medium">{{ $contenance->contenance }}</td>
                            <td>{{ $contenance->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.contenances.show', $contenance->id) }}" class="btn btn-sm btn-info btn-soft">
                                        Voir
                                    </a>
                                    <a href="{{ route('admin.contenances.edit', $contenance->id) }}" class="btn btn-sm btn-warning btn-soft">
                                        Modifier
                                    </a>
                                    <button type="button" class="btn btn-sm btn-error btn-soft"
                                            onclick="document.getElementById('modal_delete_{{ $contenance->id }}').showModal()">
                                        Supprimer
                                    </button>
                                </div>

                                {{-- Modale daisyUI de confirmation de suppression --}}
                                <dialog id="modal_delete_{{ $contenance->id }}" class="modal">
                                    <div class="modal-box">
                                        <h3 class="text-lg font-bold">Supprimer la contenance ?</h3>
                                        <p class="py-4">
                                            Voulez-vous vraiment supprimer <strong>{{ $contenance->contenance }}</strong> ?
                                            Cette action est définitive.
                                        </p>
                                        <div class="modal-action">
                                            <form method="dialog">
                                                <button class="btn">Annuler</button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.contenances.destroy', $contenance->id) }}">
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
                                    <span>Aucune contenance pour le moment. Cliquez sur « Nouvelle contenance » pour commencer.</span>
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

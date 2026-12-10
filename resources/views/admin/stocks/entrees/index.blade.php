
@extends('admin.base')

@section('content')

<div class="space-y-6">

    {{-- En-tête --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">Entrées de stock</h1>
            <p class="text-base-content/60 mt-1">
                Historique des approvisionnements enregistrés.
            </p>
        </div>

        <a href="{{ route('admin.stocks.entrees.create') }}"
           class="btn btn-primary">
            + Nouvelle entrée
        </a>
    </div>

    {{-- Message de succès --}}
    @if (session('success'))
        <div class="alert alert-success">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Tableau --}}
    <div class="card bg-base-100 shadow">
        <div class="card-body p-0">

            <div class="overflow-x-auto">
                <table class="table table-zebra">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Produit</th>
                            <th>Quantité reçue</th>
                            <th>Description</th>
                            <th>Date d'entrée</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($entrees as $entree)
                            <tr>
                                <td>{{ $entrees->firstItem() + $loop->index }}</td>

                                <td class="font-semibold">
                                    {{ $entree->produit->nom }}
                                </td>

                                <td>
                                    <span class="badge badge-success">
                                        +{{ $entree->quantite }}
                                    </span>
                                </td>

                                <td>
                                    {{ $entree->description ?? 'Aucune description' }}
                                </td>

                                <td>
                                    {{ $entree->created_at->format('d/m/Y H:i') }}
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-8 text-base-content/60">
                                    Aucune entrée de stock enregistrée.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            <div class="p-4">
                {{ $entrees->links() }}
            </div>

        </div>
    </div>

</div>

@endsection

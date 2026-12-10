
@extends('admin.base')

@section('content')

<div class="space-y-6">

    {{-- En-tête --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">Gestion des ventes</h1>
            <p class="text-base-content/60 mt-1">
                Consultez l'historique des transactions réalisées.
            </p>
        </div>

        <a href="{{ route('admin.ventes.create') }}" class="btn btn-primary">
            + Nouvelle vente
        </a>
    </div>

    {{-- Tableau des ventes --}}
    <div class="card bg-base-100 shadow">
        <div class="card-body p-0">

            <div class="overflow-x-auto">
                <table class="table table-zebra">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Référence</th>
                            <th>Produits</th>
                            <th>Total</th>
                            <th>Paiement</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($ventes as $vente)
                            <tr>
                                <td>
                                    {{ $ventes->firstItem() + $loop->index }}
                                </td>

                                <td class="font-semibold">
                                    {{ $vente->reference }}
                                </td>

                                <td>
                                    <div class="flex flex-col gap-1">
                                        <span class="badge badge-ghost">
                                            {{ $vente->lignes->count() }}
                                            {{ $vente->lignes->count() > 1 ? 'produits' : 'produit' }}
                                        </span>

                                        <span class="text-xs text-base-content/60">
                                            {{ $vente->lignes->sum('quantite') }} unité(s)
                                        </span>
                                    </div>
                                </td>

                                <td class="font-semibold">
                                    {{ number_format((float) $vente->total, 0, ',', ' ') }} Ar
                                </td>

                                <td>
                                    @if ($vente->mode_paiement === 'espece')
                                        <span class="badge badge-soft badge-info">
                                            Espèces
                                        </span>
                                    @else
                                        <span class="badge badge-info">
                                            Mobile Money
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ $vente->created_at->format('d/m/Y H:i') }}
                                </td>

                                <td>
                                    <a href="{{ route('admin.ventes.show', $vente) }}"
                                       class="btn btn-sm btn-outline">
                                        Détails
                                    </a>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7"
                                    class="text-center py-10 text-base-content/60">
                                    Aucune vente enregistrée pour le moment.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            <div class="p-4">
                {{ $ventes->links() }}
            </div>

        </div>
    </div>

</div>

@endsection

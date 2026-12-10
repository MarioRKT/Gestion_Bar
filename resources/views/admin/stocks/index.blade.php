@extends('admin.base')

@section('content')
    <div class="p-6 space-y-6">

        {{-- En-tête --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold">État des stocks</h1>
                <p class="text-sm text-gray-500">
                    Consultez les quantités actuellement disponibles.
                </p>
            </div>

            <a href="{{ route('admin.stocks.entrees.create') }}" class="btn btn-primary">
                Ajouter une entrée
            </a>
        </div>

        {{-- Tableau des stocks --}}
        <div class="card bg-base-100 shadow">
            <div class="card-body p-0">

                <div class="overflow-x-auto">
                    <table class="table table-zebra">

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Produit</th>
                                <th>Catégorie</th>
                                <th>Contenance</th>
                                <th>Stock restant</th>
                                <th>État</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($produits as $produit)
                                @php
                                    $quantite = $produit->stock?->quantite ?? 0;
                                @endphp

                                <tr>
                                    <td>{{ $produits->firstItem() + $loop->index }}</td>

                                    <td class="font-semibold">
                                        {{ $produit->nom }}
                                    </td>

                                    <td>
                                        {{ $produit->categorie->nom }}
                                    </td>

                                    <td>
                                        {{ $produit->contenance->contenance }}
                                    </td>

                                    <td class="font-bold">
                                        {{ $quantite }}
                                    </td>

                                    <td>
                                        @if ($quantite > 0)
                                            <span class="badge badge-success badge-outline">
                                                Disponible
                                            </span>
                                        @else
                                            <span class="badge badge-error badge-outline">
                                                Rupture de stock
                                            </span>
                                        @endif
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="text-center py-8">
                                        Aucun produit enregistré.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                {{-- Pagination --}}
                <div class="p-4">
                    {{ $produits->links() }}
                </div>

            </div>
        </div>

    </div>
@endsection


@extends('admin.base')

@section('content')

<div class="space-y-6">

    {{-- En-tête --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">Nouvelle entrée de stock</h1>
            <p class="text-base-content/60 mt-1">
                Enregistrer les produits reçus dans votre stock.
            </p>
        </div>

        <a href="{{ route('admin.stocks.entrees.index') }}"
           class="btn btn-outline">
            Retour
        </a>
    </div>

    {{-- Formulaire --}}
    <div class="card bg-base-100 shadow">
        <div class="card-body">

            <form action="{{ route('admin.stocks.entrees.store') }}"
                  method="POST"
                  class="space-y-5">

                @csrf

                {{-- Produit --}}
                <div class="form-control w-full">
                    <label for="produit_id" class="label">
                        <span class="label-text font-semibold">Produit</span>
                    </label>

                    <select name="produit_id"
                            id="produit_id"
                            class="select select-bordered w-full @error('produit_id') select-error @enderror"
                            required>

                        <option value="">Sélectionner un produit</option>

                        @foreach ($produits as $produit)
                            <option value="{{ $produit->id }}"
                                {{ old('produit_id') == $produit->id ? 'selected' : '' }}>
                                {{ $produit->nom }}
                                - {{ $produit->contenance->contenance }}
                            </option>
                        @endforeach

                    </select>

                    @error('produit_id')
                        <span class="text-error text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Quantité --}}
                <div class="form-control w-full">
                    <label for="quantite" class="label">
                        <span class="label-text font-semibold">Quantité reçue</span>
                    </label>

                    <input type="number"
                           name="quantite"
                           id="quantite"
                           min="1"
                           step="1"
                           value="{{ old('quantite') }}"
                           placeholder="Ex : 20"
                           class="input input-bordered w-full @error('quantite') input-error @enderror"
                           required>

                    @error('quantite')
                        <span class="text-error text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Description --}}
                <div class="form-control w-full">
                    <label for="description" class="label">
                        <span class="label-text font-semibold">
                            Description (facultatif)
                        </span>
                    </label>

                    <textarea name="description"
                              id="description"
                              rows="3"
                              maxlength="1000"
                              placeholder="Ex : Réapprovisionnement auprès du fournisseur..."
                              class="textarea textarea-bordered w-full">{{ old('description') }}</textarea>

                    @error('description')
                        <span class="text-error text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Actions --}}
                <div class="flex justify-end gap-3 pt-4 border-t border-base-300">
                    <a href="{{ route('admin.stocks.entrees.index') }}"
                       class="btn btn-ghost">
                        Annuler
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Enregistrer l'entrée
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection

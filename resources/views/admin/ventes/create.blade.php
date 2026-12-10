
@extends('admin.base')

@section('content')

<div class="space-y-6">

    {{-- En-tête --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">Nouvelle vente</h1>
            <p class="text-base-content/60 mt-1">
                Sélectionnez les produits et les quantités à vendre.
            </p>
        </div>

        <a href="{{ route('admin.ventes.index') }}" class="btn btn-outline">
            Retour
        </a>
    </div>

    {{-- Formulaire --}}
    <form action="{{ route('admin.ventes.store') }}" method="POST"
          class="space-y-6">

        @csrf

        {{-- Mode de paiement --}}
        <div class="card bg-base-100 shadow">
            <div class="card-body">
                <h2 class="card-title text-lg">Mode de paiement</h2>

                <select name="mode_paiement"
                        class="select select-bordered w-full max-w-md @error('mode_paiement') select-error @enderror"
                        required>
                    <option value="">Choisir un mode de paiement</option>
                    <option value="espece" {{ old('mode_paiement') == 'espece' ? 'selected' : '' }}>
                        Espèces
                    </option>
                    <option value="mobile_money" {{ old('mode_paiement') == 'mobile_money' ? 'selected' : '' }}>
                        Mobile Money
                    </option>
                </select>

                @error('mode_paiement')
                    <p class="text-error text-sm">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Produits --}}
        <div class="card bg-base-100 shadow">
            <div class="card-body space-y-4">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <h2 class="card-title text-lg">Produits vendus</h2>

                    <button type="button" id="ajouter-ligne" class="btn btn-primary btn-sm">
                        + Ajouter un produit
                    </button>
                </div>

                @error('lignes')
                    <div class="alert alert-error">
                        <span>{{ $message }}</span>
                    </div>
                @enderror

                <div id="liste-lignes" class="space-y-4">

                    @php
                        $anciennesLignes = old('lignes', [
                            ['produit_id' => '', 'quantite' => 1]
                        ]);
                    @endphp

                    @foreach ($anciennesLignes as $index => $ancienneLigne)
                        <div class="ligne-produit grid grid-cols-1 md:grid-cols-12 gap-3 items-end border border-base-300 rounded-lg p-4">

                            <div class="md:col-span-6">
                                <label class="label">
                                    <span class="label-text font-semibold">Produit</span>
                                </label>

                                <select name="lignes[{{ $index }}][produit_id]"
                                        class="select select-bordered w-full select-produit"
                                        required>

                                    <option value="">Sélectionner un produit</option>

                                    @foreach ($produits as $produit)
                                        @php
                                            $quantiteStock = $produit->stock?->quantite ?? 0;
                                        @endphp

                                        <option value="{{ $produit->id }}"
                                                data-prix="{{ $produit->prix_unitaire }}"
                                                data-stock="{{ $quantiteStock }}"
                                                {{ $quantiteStock <= 0 ? 'disabled' : '' }}
                                                {{ ($ancienneLigne['produit_id'] ?? '') == $produit->id ? 'selected' : '' }}>

                                            {{ $produit->nom }}
                                            - {{ $produit->contenance->contenance }}
                                            (Stock : {{ $quantiteStock }})
                                        </option>
                                    @endforeach

                                </select>

                                @error("lignes.$index.produit_id")
                                    <p class="text-error text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-3">
                                <label class="label">
                                    <span class="label-text font-semibold">Quantité</span>
                                </label>

                                <input type="number"
                                       name="lignes[{{ $index }}][quantite]"
                                       min="1"
                                       step="1"
                                       value="{{ $ancienneLigne['quantite'] ?? 1 }}"
                                       class="input input-bordered w-full"
                                       required>

                                @error("lignes.$index.quantite")
                                    <p class="text-error text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-3">
                                <button type="button"
                                        class="btn btn-error btn-outline w-full supprimer-ligne">
                                    Supprimer
                                </button>
                            </div>

                        </div>
                    @endforeach

                </div>

                {{-- Modèle pour les nouvelles lignes --}}
                <template id="modele-ligne">
                    <div class="ligne-produit grid grid-cols-1 md:grid-cols-12 gap-3 items-end border border-base-300 rounded-lg p-4">

                        <div class="md:col-span-6">
                            <label class="label">
                                <span class="label-text font-semibold">Produit</span>
                            </label>

                            <select class="select select-bordered w-full select-produit"
                                    required>
                                <option value="">Sélectionner un produit</option>

                                @foreach ($produits as $produit)
                                    @php
                                        $quantiteStock = $produit->stock?->quantite ?? 0;
                                    @endphp

                                    <option value="{{ $produit->id }}"
                                            data-prix="{{ $produit->prix_unitaire }}"
                                            data-stock="{{ $quantiteStock }}"
                                            {{ $quantiteStock <= 0 ? 'disabled' : '' }}>
                                        {{ $produit->nom }}
                                        - {{ $produit->contenance->contenance }}
                                        (Stock : {{ $quantiteStock }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="md:col-span-3">
                            <label class="label">
                                <span class="label-text font-semibold">Quantité</span>
                            </label>

                            <input type="number" min="1" step="1"
                                   value="1"
                                   class="input input-bordered w-full"
                                   required>
                        </div>

                        <div class="md:col-span-3">
                            <button type="button"
                                    class="btn btn-error btn-outline w-full supprimer-ligne">
                                Supprimer
                            </button>
                        </div>

                    </div>
                </template>

                <div class="flex justify-end border-t border-base-300 pt-4">
                    <button type="submit" class="btn btn-primary">
                        Enregistrer la vente
                    </button>
                </div>

            </div>
        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const liste = document.getElementById('liste-lignes');
    const boutonAjouter = document.getElementById('ajouter-ligne');
    const modele = document.getElementById('modele-ligne');

    let prochainIndex = {{ count($anciennesLignes) }};

    function ajouterLigne() {
        const nouvelleLigne = modele.content.cloneNode(true);
        const ligne = nouvelleLigne.querySelector('.ligne-produit');

        const select = ligne.querySelector('select');
        const quantite = ligne.querySelector('input[type="number"]');

        select.name = `lignes[${prochainIndex}][produit_id]`;
        quantite.name = `lignes[${prochainIndex}][quantite]`;

        prochainIndex++;

        liste.appendChild(nouvelleLigne);
    }

    boutonAjouter.addEventListener('click', ajouterLigne);

    liste.addEventListener('click', function (event) {
        if (event.target.classList.contains('supprimer-ligne')) {
            const lignes = liste.querySelectorAll('.ligne-produit');

            if (lignes.length > 1) {
                event.target.closest('.ligne-produit').remove();
            }
        }
    });

});
</script>

@endsection

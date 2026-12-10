<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\MouvementStock;
use App\Models\Produit;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EntreeStockController extends Controller
{
    /**
     * Afficher l'historique des entrées de stock.
     */
    public function index()
    {
        $entrees = MouvementStock::with('produit')
            ->where('type', 'entree')
            ->latest()
            ->paginate(10);

        return view('admin.stocks.entrees.index', compact('entrees'));
    }

    /**
     * Afficher le formulaire d'entrée de stock.
     */
    public function create()
    {
        $produits = Produit::with(['categorie', 'contenance'])
            ->orderBy('nom')
            ->get();

        return view('admin.stocks.entrees.create', compact('produits'));
    }

    /**
     * Enregistrer une entrée de stock.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'produit_id' => ['required', 'exists:produits,id'],
            'quantite' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'produit_id.required' => 'Veuillez sélectionner un produit.',
            'produit_id.exists' => 'Le produit sélectionné est invalide.',
            'quantite.required' => 'La quantité est obligatoire.',
            'quantite.integer' => 'La quantité doit être un nombre entier.',
            'quantite.min' => 'La quantité doit être au minimum de 1.',
            'description.max' => 'La description ne doit pas dépasser 1000 caractères.',
        ]);

        DB::transaction(function () use ($validated) {

            // Récupérer le stock du produit ou le créer à zéro.
            Stock::firstOrCreate(
                ['produit_id' => $validated['produit_id']],
                ['quantite' => 0]
            );

            // Verrouiller la ligne pendant la mise à jour.
            $stock = Stock::where('produit_id', $validated['produit_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Augmenter la quantité disponible.
            $stock->increment('quantite', $validated['quantite']);

            // Enregistrer le mouvement d'entrée.
            MouvementStock::create([
                'produit_id' => $validated['produit_id'],
                'type' => 'entree',
                'quantite' => $validated['quantite'],
                'description' => $validated['description'] ?? null,
            ]);
        });

        return redirect()
            ->route('admin.stocks.entrees.index')
            ->with('success', 'L’entrée de stock a été enregistrée avec succès.');
    }
}
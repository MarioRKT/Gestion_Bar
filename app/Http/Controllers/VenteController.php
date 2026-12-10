<?php

namespace App\Http\Controllers;

use App\Models\Vente;
use App\Models\Produit;
use App\Models\Stock;
use App\Models\MouvementStock;
use App\Models\LigneVente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class VenteController extends Controller
{
    /**
     * Afficher l'historique des ventes.
     */
    public function index()
    {
        $ventes = Vente::with('lignes.produit')
            ->latest()
            ->paginate(10);

        return view('admin.ventes.index', compact('ventes'));
    }

    /**
     * Afficher le formulaire de vente.
     */
    public function create()
    {
        $produits = Produit::with(['categorie', 'contenance', 'stock'])
            ->orderBy('nom')
            ->get();

        return view('admin.ventes.create', compact('produits'));
    }

    /**
     * Enregistrer une nouvelle vente.
     */
    public function store(Request $request)
    {
        // 1. Validation des données reçues.
        $validated = $request->validate([
            'mode_paiement' => [
                'required',
                'in:espece,mobile_money',
            ],

            'lignes' => [
                'required',
                'array',
                'min:1',
            ],

            'lignes.*.produit_id' => [
                'required',
                'integer',
                'distinct',
                'exists:produits,id',
            ],

            'lignes.*.quantite' => [
                'required',
                'integer',
                'min:1',
            ],
        ], [
            'mode_paiement.required' => 'Veuillez choisir un mode de paiement.',
            'mode_paiement.in' => 'Le mode de paiement sélectionné est invalide.',
            'lignes.required' => 'Veuillez ajouter au moins un produit.',
            'lignes.min' => 'Une vente doit contenir au moins un produit.',
            'lignes.*.produit_id.required' => 'Veuillez sélectionner un produit.',
            'lignes.*.produit_id.distinct' => 'Un produit ne doit apparaître qu’une seule fois dans la vente.',
            'lignes.*.produit_id.exists' => 'Un produit sélectionné est invalide.',
            'lignes.*.quantite.required' => 'La quantité est obligatoire.',
            'lignes.*.quantite.integer' => 'La quantité doit être un nombre entier.',
            'lignes.*.quantite.min' => 'La quantité doit être au minimum de 1.',
        ]);

        // 2. Trier les produits pour verrouiller les stocks dans un ordre stable.
        $lignes = collect($validated['lignes'])
            ->sortBy('produit_id')
            ->values();

        // 3. Exécuter toutes les opérations dans une transaction.
        $vente = DB::transaction(function () use ($validated, $lignes) {

            $details = [];
            $totalCentimes = 0;

            // Vérifier les stocks et calculer les montants.
            foreach ($lignes as $ligne) {

                $produit = Produit::findOrFail($ligne['produit_id']);

                $stock = Stock::where('produit_id', $produit->id)
                    ->lockForUpdate()
                    ->first();

                // Vérifier l'existence du stock.
                if (!$stock) {
                    throw ValidationException::withMessages([
                        'lignes' => "Aucun stock n'est initialisé pour {$produit->nom}.",
                    ]);
                }

                // Vérifier la quantité disponible.
                if ($stock->quantite < $ligne['quantite']) {
                    throw ValidationException::withMessages([
                        'lignes' => "Stock insuffisant pour {$produit->nom}. Disponible : {$stock->quantite}.",
                    ]);
                }

                // Récupérer le prix actuel du produit.
                $prixCentimes = (int) round(
                    (float) $produit->prix_unitaire * 100
                );

                // Calculer le sous-total en centimes.
                $sousTotalCentimes = $prixCentimes * $ligne['quantite'];

                $totalCentimes += $sousTotalCentimes;

                $details[] = [
                    'produit' => $produit,
                    'stock' => $stock,
                    'quantite' => $ligne['quantite'],
                    'prix_unitaire' => number_format(
                        $prixCentimes / 100,
                        2,
                        '.',
                        ''
                    ),
                    'sous_total' => number_format(
                        $sousTotalCentimes / 100,
                        2,
                        '.',
                        ''
                    ),
                ];
            }

            // 4. Générer une référence unique. format: VEN - JourMoisAnnée - Numéro de vente
            $date = now()->format('dmY');

            $nombreVentes = Vente::whereDate('created_at', today())->count();

            $numeroVente = str_pad($nombreVentes + 1, 3, '0', STR_PAD_LEFT);

            $reference = 'VEN-' . $date . '-' . $numeroVente;

            // 5. Créer la vente principale.
            $vente = Vente::create([
                'reference' => $reference,
                'total' => number_format(
                    $totalCentimes / 100,
                    2,
                    '.',
                    ''
                ),
                'mode_paiement' => $validated['mode_paiement'],
            ]);

            // 6. Enregistrer les lignes, diminuer le stock
            // et créer les mouvements de sortie.
            foreach ($details as $detail) {

                LigneVente::create([
                    'vente_id' => $vente->id,
                    'produit_id' => $detail['produit']->id,
                    'quantite' => $detail['quantite'],
                    'prix_unitaire' => $detail['prix_unitaire'],
                    'sous_total' => $detail['sous_total'],
                ]);

                // Diminuer le stock.
                $detail['stock']->decrement(
                    'quantite',
                    $detail['quantite']
                );

                // Enregistrer le mouvement de sortie.
                MouvementStock::create([
                    'produit_id' => $detail['produit']->id,
                    'type' => 'sortie',
                    'quantite' => $detail['quantite'],
                    'description' => 'Vente ' . $reference,
                ]);
            }

            return $vente;
        });

        // 7. Rediriger vers le détail de la vente.
        return redirect()
            ->route('admin.ventes.index')
            ->with('success', 'La vente a été enregistrée avec succès.');
    }

    /**
     * Afficher le détail d'une vente.
     */
    public function show(Vente $vente)
    {
        $vente->load('lignes.produit');

        return view('admin.ventes.show', compact('vente'));
    }
}

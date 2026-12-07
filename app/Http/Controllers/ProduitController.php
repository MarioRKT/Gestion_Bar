<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Contenance;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProduitController extends Controller
{
    /**
     * Affiche la liste des produits.
     */
    public function index()
    {
        // with() charge la catégorie et la contenance de chaque produit en une seule fois
        // (on évite ainsi une requête SQL par ligne du tableau)
        $produits = Produit::with(['categorie', 'contenance'])
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.produits.index', compact('produits'));
    }

    /**
     * Affiche le formulaire de création.
     */
    public function create()
    {
        // Les listes déroulantes du formulaire
        $categories  = Categorie::orderBy('nom')->get();
        $contenances = Contenance::orderBy('contenance')->get();

        return view('admin.produits.create', compact('categories', 'contenances'));
    }

    /**
     * Enregistre un nouveau produit en base.
     */
    public function store(Request $request)
    {
        $request->validate($this->regles(), $this->messages());

        Produit::create([
            'nom'           => $request->nom,
            'categorie_id'  => $request->categorie_id,
            'contenance_id' => $request->contenance_id,
            'prix_unitaire' => $request->prix_unitaire,
        ]);

        return redirect()
            ->route('admin.produits.index')
            ->with('success', 'Le produit a bien été créé.');
    }

    /**
     * Affiche le détail d'un produit.
     */
    public function show(string $id)
    {
        $produit = Produit::with(['categorie', 'contenance'])->findOrFail($id);

        return view('admin.produits.show', compact('produit'));
    }

    /**
     * Affiche le formulaire de modification.
     */
    public function edit(string $id)
    {
        $produit     = Produit::findOrFail($id);
        $categories  = Categorie::orderBy('nom')->get();
        $contenances = Contenance::orderBy('contenance')->get();

        return view('admin.produits.edit', compact('produit', 'categories', 'contenances'));
    }

    /**
     * Met à jour un produit en base.
     */
    public function update(Request $request, string $id)
    {
        $produit = Produit::findOrFail($id);

        $request->validate($this->regles($id), $this->messages());

        $produit->update([
            'nom'           => $request->nom,
            'categorie_id'  => $request->categorie_id,
            'contenance_id' => $request->contenance_id,
            'prix_unitaire' => $request->prix_unitaire,
        ]);

        return redirect()
            ->route('admin.produits.index')
            ->with('success', 'Le produit a bien été modifié.');
    }

    /**
     * Supprime un produit.
     */
    public function destroy(string $id)
    {
        $produit = Produit::findOrFail($id);
        $produit->delete();

        return redirect()
            ->route('admin.produits.index')
            ->with('success', 'Le produit a bien été supprimé.');
    }

    /**
     * Règles de validation, communes à store() et update().
     * $id est fourni lors d'une modification pour ignorer le produit lui-même.
     */
    private function regles(?string $id = null): array
    {
        return [
            // Le nom doit être unique pour une même contenance
            'nom' => [
                'required', 'string', 'max:150',
                Rule::unique('produits', 'nom')
                    ->where('contenance_id', request('contenance_id'))
                    ->ignore($id),
            ],
            // exists : la valeur doit correspondre à un id présent dans la table
            'categorie_id'  => 'required|exists:categories,id',
            'contenance_id' => 'required|exists:contenances,id',
            'prix_unitaire' => 'required|numeric|min:0|max:99999999.99',
        ];
    }

    /**
     * Messages de validation en français.
     */
    private function messages(): array
    {
        return [
            'nom.required'           => 'Le nom du produit est obligatoire.',
            'nom.max'                => 'Le nom ne doit pas dépasser 150 caractères.',
            'nom.unique'             => 'Ce produit existe déjà dans cette contenance.',
            'categorie_id.required'  => 'Choisissez une catégorie.',
            'categorie_id.exists'    => 'La catégorie choisie n\'existe pas.',
            'contenance_id.required' => 'Choisissez une contenance.',
            'contenance_id.exists'   => 'La contenance choisie n\'existe pas.',
            'prix_unitaire.required' => 'Le prix unitaire est obligatoire.',
            'prix_unitaire.numeric'  => 'Le prix unitaire doit être un nombre.',
            'prix_unitaire.min'      => 'Le prix unitaire ne peut pas être négatif.',
        ];
    }
}
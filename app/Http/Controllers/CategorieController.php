<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    /**
     * Affiche la liste des catégories.
     */
    public function index()
    {
        $categories = Categorie::orderBy('nom')->get();

        return view('admin.categorie.index', compact('categories'));
    }

    /**
     * Affiche le formulaire de création.
     */
    public function create()
    {
        return view('admin.categorie.create');
    }

    /**
     * Enregistre une nouvelle catégorie en base.
     */
    public function store(Request $request)
    {
        // 1. Validation des données envoyées par le formulaire
        $request->validate([
            'nom' => 'required|string|max:100|unique:categories,nom',
        ], [
            'nom.required' => 'Le nom de la catégorie est obligatoire.',
            'nom.max'      => 'Le nom ne doit pas dépasser 100 caractères.',
            'nom.unique'   => 'Une catégorie porte déjà ce nom.',
        ]);

        // 2. Création de la catégorie
        Categorie::create([
            'nom' => $request->nom,
        ]);

        // 3. Retour à la liste avec un message de succès
        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'La catégorie a bien été créée.');
    }

    /**
     * Affiche le détail d'une catégorie.
     */
    public function show(string $id)
    {
        // findOrFail renvoie une page 404 si l'id n'existe pas
        $categorie = Categorie::findOrFail($id);

        return view('admin.categorie.show', compact('categorie'));
    }

    /**
     * Affiche le formulaire de modification.
     */
    public function edit(string $id)
    {
        $categorie = Categorie::findOrFail($id);

        return view('admin.categorie.edit', compact('categorie'));
    }

    /**
     * Met à jour une catégorie en base.
     */
    public function update(Request $request, string $id)
    {
        $categorie = Categorie::findOrFail($id);

        // ",{$id}" à la fin de la règle unique ignore la catégorie en cours de modification
        $request->validate([
            'nom' => "required|string|max:100|unique:categories,nom,{$id}",
        ], [
            'nom.required' => 'Le nom de la catégorie est obligatoire.',
            'nom.max'      => 'Le nom ne doit pas dépasser 100 caractères.',
            'nom.unique'   => 'Une catégorie porte déjà ce nom.',
        ]);

        $categorie->update([
            'nom' => $request->nom,
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'La catégorie a bien été modifiée.');
    }

    /**
     * Supprime une catégorie.
     */
    public function destroy(string $id)
    {
        $categorie = Categorie::findOrFail($id);

        // On refuse la suppression si des produits utilisent encore cette catégorie
        if ($categorie->produits()->exists()) {
            return redirect()
                ->route('admin.categories.index')
                ->with('error', 'Impossible de supprimer cette catégorie : des produits y sont encore rattachés.');
        }

        $categorie->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'La catégorie a bien été supprimée.');
    }
}

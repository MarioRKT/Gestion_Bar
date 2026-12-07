<?php

namespace App\Http\Controllers;

use App\Models\Contenance;
use Illuminate\Http\Request;

class ContenanceController extends Controller
{
    /**
     * Affiche la liste des contenances.
     */
    public function index()
    {
        $contenances = Contenance::orderBy('id', 'DESC')->get();

        return view('admin.contenances.index', compact('contenances'));
    }

    /**
     * Affiche le formulaire de création.
     */
    public function create()
    {
        return view('admin.contenances.create');
    }

    /**
     * Enregistre une nouvelle contenance en base.
     */
    public function store(Request $request)
    {
        // 1. Validation des données envoyées par le formulaire
        $request->validate([
            'contenance' => 'required|string|max:50|unique:contenances,contenance',
        ], [
            'contenance.required' => 'La contenance est obligatoire (ex : 33 cl).',
            'contenance.max'      => 'La contenance ne doit pas dépasser 50 caractères.',
            'contenance.unique'   => 'Cette contenance existe déjà.',
        ]);

        // 2. Création de la contenance
        Contenance::create([
            'contenance' => $request->contenance,
        ]);

        // 3. Retour à la liste avec un message de succès
        return redirect()
            ->route('admin.contenances.index')
            ->with('success', 'La contenance a bien été créée.');
    }

    /**
     * Affiche le détail d'une contenance.
     */
    public function show(string $id)
    {
        // findOrFail renvoie une page 404 si l'id n'existe pas
        $contenance = Contenance::findOrFail($id);

        return view('admin.contenances.show', compact('contenance'));
    }

    /**
     * Affiche le formulaire de modification.
     */
    public function edit(string $id)
    {
        $contenance = Contenance::findOrFail($id);

        return view('admin.contenances.edit', compact('contenance'));
    }

    /**
     * Met à jour une contenance en base.
     */
    public function update(Request $request, string $id)
    {
        $contenance = Contenance::findOrFail($id);

        // ",{$id}" à la fin de la règle unique ignore la contenance en cours de modification
        $request->validate([
            'contenance' => "required|string|max:50|unique:contenances,contenance,{$id}",
        ], [
            'contenance.required' => 'La contenance est obligatoire (ex : 33 cl).',
            'contenance.max'      => 'La contenance ne doit pas dépasser 50 caractères.',
            'contenance.unique'   => 'Cette contenance existe déjà.',
        ]);

        $contenance->update([
            'contenance' => $request->contenance,
        ]);

        return redirect()
            ->route('admin.contenances.index')
            ->with('success', 'La contenance a bien été modifiée.');
    }

    /**
     * Supprime une contenance.
     */
    public function destroy(string $id)
    {
        $contenance = Contenance::findOrFail($id);

        // On refuse la suppression si des produits utilisent encore cette contenance
        if ($contenance->produits()->exists()) {
            return redirect()
                ->route('admin.contenances.index')
                ->with('error', 'Impossible de supprimer cette contenance : des produits y sont encore rattachés.');
        }

        $contenance->delete();

        return redirect()
            ->route('admin.contenances.index')
            ->with('success', 'La contenance a bien été supprimée.');
    }
}

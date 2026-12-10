<?php

namespace App\Http\Controllers;

use App\Models\Produit;

class StockController extends Controller
{
    /**
     * Afficher les stocks disponibles.
     */
    public function index()
    {
        $produits = Produit::with([
            'categorie',
            'contenance',
            'stock'
        ])
            ->orderBy('nom')
            ->paginate(10);

        return view('admin.stocks.index', compact('produits'));
    }
}

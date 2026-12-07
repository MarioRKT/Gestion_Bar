<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contenance extends Model
{
    // Colonnes qu'on autorise à remplir avec create() et update()
    protected $fillable = [
        'contenance',
    ];

    /**
     * Relation one to many : une contenance possède plusieurs produits.
     * Laravel utilise automatiquement la colonne contenance_id de la table produits.
     */
    public function produits(): HasMany
    {
        return $this->hasMany(Produit::class);
    }
}
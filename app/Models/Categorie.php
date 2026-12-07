<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categorie extends Model
{
    protected $table = 'categories';

    // Colonnes qu'on autorise à remplir avec create() et update()
    protected $fillable = [
        'nom',
    ];

    /**
     * Relation one to many : une catégorie possède plusieurs produits.
     * Laravel utilise automatiquement la colonne categorie_id de la table produits.
     */
    public function produits(): HasMany
    {
        return $this->hasMany(Produit::class);
    }
}
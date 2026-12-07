<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Produit extends Model
{
    // Colonnes qu'on autorise à remplir avec create() et update()
    protected $fillable = [
        'nom',
        'categorie_id',
        'contenance_id',
        'prix_unitaire',
    ];

    // Laravel convertit automatiquement prix_unitaire en nombre à 2 décimales
    protected $casts = [
        'prix_unitaire' => 'decimal:2',
    ];

    /**
     * Relation inverse : un produit appartient à une catégorie.
     * Utilise la colonne categorie_id.
     */
    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class);
    }

    /**
     * Relation inverse : un produit appartient à une contenance.
     * Utilise la colonne contenance_id.
     */
    public function contenance(): BelongsTo
    {
        return $this->belongsTo(Contenance::class);
    }
}
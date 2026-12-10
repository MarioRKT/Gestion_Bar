<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vente extends Model
{
    protected $fillable = [
        'reference',
        'total',
        'mode_paiement',
    ];

    protected $casts = [
        'total' => 'decimal:2',
    ];

    /**
     * Une vente possède plusieurs lignes.
     */
    public function lignes(): HasMany
    {
        return $this->hasMany(LigneVente::class);
    }
}

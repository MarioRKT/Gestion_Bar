<?php

namespace App\Models;

use App\Models\Produit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Stock extends Model
{
    
    protected $fillable = [
        'produit_id',
        'quantite',
    ];

    protected $casts = [
        'quantite' => 'integer',
    ];

    /**
     * Un stock appartient à un produit.
     */
    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class);
    }

}

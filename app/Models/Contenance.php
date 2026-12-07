<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contenance extends Model
{
    // Colonnes qu'on autorise à remplir avec create() et update()
    protected $fillable = [
        'contenance',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Fournisseur extends Model
{
    protected $fillable = [
        'nom',
        'description'
    ];

    // Un fournisseur possède plusieurs approvisionnements
    public function approvisionnements(): HasMany
    {
        return $this->hasMany(Approvisionnement::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Zona extends Model
{
    protected $fillable = ['nombre'];

    public function modulos(): HasMany
    {
        return $this->hasMany(Modulo::class);
    }
}

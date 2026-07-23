<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChecklistItem extends Model
{
    protected $fillable = ['tipo_inspeccion', 'seccion', 'codigo', 'descripcion', 'orden'];

    public function scopeParaTipo($query, string $tipo)
    {
        return $query->where('tipo_inspeccion', $tipo)->orderBy('orden');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InspeccionEmpleado extends Model
{
    protected $fillable = [
        'inspeccion_id', 'nombre', 'cedula',
        'carnet_manipulador_verde', 'fecha_vencimiento_carnet_verde',
        'carnet_salud_blanco', 'fecha_vencimiento_carnet_blanco',
    ];

    protected $casts = [
        'carnet_manipulador_verde' => 'boolean',
        'fecha_vencimiento_carnet_verde' => 'date',
        'carnet_salud_blanco' => 'boolean',
        'fecha_vencimiento_carnet_blanco' => 'date',
    ];

    public function inspeccion(): BelongsTo
    {
        return $this->belongsTo(Inspeccion::class);
    }
}

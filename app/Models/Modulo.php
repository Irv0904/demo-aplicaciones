<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Modulo extends Model
{
    protected $fillable = ['zona_id', 'nombre', 'arrendatario', 'cedula', 'administrador', 'celular_correo', 'actividad_local'];

    public function zona(): BelongsTo
    {
        return $this->belongsTo(Zona::class);
    }
}

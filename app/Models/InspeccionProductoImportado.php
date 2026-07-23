<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InspeccionProductoImportado extends Model
{
    protected $table = 'inspeccion_productos_importados';

    protected $fillable = [
        'inspeccion_id', 'item', 'empresa', 'pais_procedencia',
        'fecha_cosecha', 'fecha_empaque', 'fecha_vencimiento',
    ];

    protected $casts = [
        'fecha_cosecha' => 'date',
        'fecha_empaque' => 'date',
        'fecha_vencimiento' => 'date',
    ];

    public function inspeccion(): BelongsTo
    {
        return $this->belongsTo(Inspeccion::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InspeccionOrganoleptico extends Model
{
    protected $table = 'inspeccion_organolepticos';

    protected $fillable = [
        'inspeccion_id', 'producto', 'olor_conforme', 'textura_conforme', 'color_conforme', 'no_conformidad',
    ];

    protected $casts = [
        'olor_conforme' => 'boolean',
        'textura_conforme' => 'boolean',
        'color_conforme' => 'boolean',
    ];

    public function inspeccion(): BelongsTo
    {
        return $this->belongsTo(Inspeccion::class);
    }
}

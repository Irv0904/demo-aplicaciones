<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InspeccionChecklistRespuesta extends Model
{
    protected $fillable = ['inspeccion_id', 'checklist_item_id', 'conforme', 'observacion'];

    protected $casts = [
        'conforme' => 'boolean',
    ];

    public function inspeccion(): BelongsTo
    {
        return $this->belongsTo(Inspeccion::class);
    }

    public function checklistItem(): BelongsTo
    {
        return $this->belongsTo(ChecklistItem::class);
    }
}

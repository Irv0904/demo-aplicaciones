<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReporteIncidencia extends Model
{
    protected $table = 'reportes_incidencia';

    protected $fillable = [
        'codigo', 'version', 'fecha_emision', 'user_id',
        'acontecimiento', 'articulos_infringidos', 'reporte_relacionado_id',
        'realizado_por', 'discutido_con', 'validado_por',
        'firma_realizado_base64', 'firma_discutido_base64', 'firma_validado_base64',
    ];

    protected $casts = [
        'fecha_emision' => 'date',
    ];

    public function creador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function reporteRelacionado(): BelongsTo
    {
        return $this->belongsTo(self::class, 'reporte_relacionado_id');
    }

    public function reportesQueLoReferencian(): HasMany
    {
        return $this->hasMany(self::class, 'reporte_relacionado_id');
    }

    public static function siguienteCodigo(): string
    {
        $ultimo = self::query()
            ->selectRaw("MAX(CAST(SUBSTRING(codigo, 4) AS UNSIGNED)) as numero")
            ->value('numero');

        $siguiente = ((int) $ultimo) + 1;

        return 'RE-' . str_pad((string) $siguiente, 3, '0', STR_PAD_LEFT);
    }
}

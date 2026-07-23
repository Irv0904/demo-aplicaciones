<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Inspeccion extends Model
{
    protected $table = 'inspecciones';

    public const TIPO_MODULO = 'modulo';
    public const TIPO_CUARTO_FRIO = 'cuarto_frio';
    public const TIPO_RESTAURANTE = 'restaurante';
    public const TIPO_CUARTOS_FRIOS_COMPARTIDOS = 'cuartos_frios_compartidos';
    public const TIPO_AREAS_ABIERTAS = 'areas_abiertas';

    public const TIPOS = [
        self::TIPO_MODULO => 'Inspección Volcán/Dolega',
        self::TIPO_CUARTO_FRIO => 'Inspección Cerro Punta/El Ejido - Cuarto Frío',
        self::TIPO_RESTAURANTE => 'Inspección Cerro Punta/El Ejido - Restaurantes',
        self::TIPO_CUARTOS_FRIOS_COMPARTIDOS => 'Inspección Dolega',
        self::TIPO_AREAS_ABIERTAS => 'Inspección Áreas Abiertas',
    ];

    /** Nombres de zonas (catálogo `zonas`) permitidas para cada tipo de inspección. Vacío = sin restricción. */
    public const ZONAS_POR_TIPO = [
        self::TIPO_MODULO => ['Volcán', 'Dolega'],
        self::TIPO_CUARTO_FRIO => ['Cerro Punta', 'El Ejido'],
        self::TIPO_RESTAURANTE => ['Cerro Punta', 'El Ejido'],
        self::TIPO_CUARTOS_FRIOS_COMPARTIDOS => ['Dolega'],
        self::TIPO_AREAS_ABIERTAS => [],
    ];

    public const TIPOS_VISITA = [
        'primera' => 'Primera',
        'reinspeccion' => 'Reinspección',
        'operativo' => 'Operativo',
    ];

    /** Catálogo temporal de ejemplo para el selector de producto en Propiedades Organolépticas. */
    public const PRODUCTOS_ORGANOLEPTICOS = [
        'Tomate',
        'Cebolla',
        'Papa',
        'Zanahoria',
        'Plátano',
    ];

    protected $fillable = [
        'tipo', 'tipo_visita', 'user_id', 'zona_id', 'zona_texto', 'modulo_id',
        'fecha', 'arrendatario', 'administrador', 'celular_correo', 'actividad_local',
        'nombre_restaurante', 'tolda',
        'organoleptico_producto',
        'organoleptico_olor_conforme', 'organoleptico_textura_conforme', 'organoleptico_color_conforme',
        'organoleptico_no_conformidad',
        'cf_temperatura', 'cf_pallets_plastico', 'cf_aceptable',
        'observaciones',
        'firma_arrendatario_nombre', 'firma_arrendatario_cedula', 'firma_arrendatario_base64',
        'firma_representante_nombre', 'firma_representante_base64',
        'enviado_at',
    ];

    protected $casts = [
        'fecha' => 'date',
        'enviado_at' => 'datetime',
        'organoleptico_olor_conforme' => 'boolean',
        'organoleptico_textura_conforme' => 'boolean',
        'organoleptico_color_conforme' => 'boolean',
        'cf_pallets_plastico' => 'boolean',
        'cf_aceptable' => 'boolean',
    ];

    public function inspector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function zona(): BelongsTo
    {
        return $this->belongsTo(Zona::class);
    }

    public function modulo(): BelongsTo
    {
        return $this->belongsTo(Modulo::class);
    }

    public function checklistRespuestas(): HasMany
    {
        return $this->hasMany(InspeccionChecklistRespuesta::class);
    }

    public function productosImportados(): HasMany
    {
        return $this->hasMany(InspeccionProductoImportado::class);
    }

    public function empleados(): HasMany
    {
        return $this->hasMany(InspeccionEmpleado::class);
    }

    public function tipoLabel(): string
    {
        return self::TIPOS[$this->tipo] ?? $this->tipo;
    }
}

<?php

namespace App\Livewire;

use App\Models\ChecklistItem;
use App\Models\Inspeccion;
use App\Models\InspeccionEmpleado;
use App\Models\InspeccionProductoImportado;
use App\Models\Modulo;
use App\Models\Zona;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Component;

class InspeccionForm extends Component
{
    public string $tipo;

    public int $step = 1;

    // Datos generales
    public ?int $zona_id = null;
    public string $zona_texto = '';
    public ?int $modulo_id = null;
    public string $fecha;
    public string $tipo_visita = 'primera';
    public string $arrendatario = '';
    public string $administrador = '';
    public string $celular_correo = '';
    public string $actividad_local = '';
    public string $nombre_restaurante = '';
    public string $tolda = '';

    // Checklist: [checklist_item_id => ['conforme' => bool]]
    public array $checklist = [];

    // Propiedades organolépticas
    public string $organoleptico_producto = '';
    public ?bool $organoleptico_olor_conforme = null;
    public ?bool $organoleptico_textura_conforme = null;
    public ?bool $organoleptico_color_conforme = null;
    public string $organoleptico_no_conformidad = '';

    // Productos importados (repetible)
    public array $productosImportados = [];

    // Empleados (solo restaurante)
    public array $empleados = [];

    // Exclusivo cuarto frío
    public ?float $cf_temperatura = null;
    public ?bool $cf_pallets_plastico = null;
    public ?bool $cf_aceptable = null;

    public string $observaciones = '';

    // Firmas
    public string $firma_arrendatario_nombre = '';
    public string $firma_arrendatario_cedula = '';
    public string $firma_arrendatario_base64 = '';
    public string $firma_representante_nombre = '';

    public function mount(string $tipo): void
    {
        if (! array_key_exists($tipo, Inspeccion::TIPOS)) {
            abort(404);
        }

        $this->tipo = $tipo;
        $this->fecha = now()->format('Y-m-d');
        $this->firma_representante_nombre = Auth::user()->name;

        foreach (ChecklistItem::paraTipo($tipo)->get() as $item) {
            $this->checklist[$item->id] = ['conforme' => null];
        }

        $this->productosImportados = [
            ['item' => '', 'empresa' => '', 'pais_procedencia' => '', 'fecha_cosecha' => '', 'fecha_empaque' => '', 'fecha_vencimiento' => ''],
        ];

        $this->empleados = [
            $this->empleadoVacio(),
        ];
    }

    protected function empleadoVacio(): array
    {
        return [
            'nombre' => '',
            'cedula' => '',
            'carnet_manipulador_verde' => false,
            'fecha_vencimiento_carnet_verde' => '',
            'carnet_salud_blanco' => false,
            'fecha_vencimiento_carnet_blanco' => '',
        ];
    }

    #[Computed]
    public function tituloTipo(): string
    {
        return Inspeccion::TIPOS[$this->tipo];
    }

    #[Computed]
    public function zonas()
    {
        $permitidas = Inspeccion::ZONAS_POR_TIPO[$this->tipo] ?? [];

        $query = Zona::orderBy('nombre');

        if (! empty($permitidas)) {
            $query->whereIn('nombre', $permitidas);
        }

        return $query->get();
    }

    #[Computed]
    public function modulos()
    {
        if (! $this->zona_id) {
            return collect();
        }

        return Modulo::where('zona_id', $this->zona_id)->orderBy('nombre')->get();
    }

    public function updatedModuloId(): void
    {
        if (! $this->modulo_id) {
            return;
        }

        $modulo = Modulo::find($this->modulo_id);

        if (! $modulo) {
            return;
        }

        $this->arrendatario = $modulo->arrendatario ?? '';
        $this->administrador = $modulo->administrador ?? '';
        $this->celular_correo = $modulo->celular_correo ?? '';
        $this->actividad_local = $modulo->actividad_local ?? '';
        $this->firma_arrendatario_nombre = $modulo->arrendatario ?? '';
        $this->firma_arrendatario_cedula = $modulo->cedula ?? '';
    }

    #[Computed]
    public function checklistPorSeccion()
    {
        return ChecklistItem::paraTipo($this->tipo)->get()->groupBy('seccion');
    }

    public function addProductoImportado(): void
    {
        $this->productosImportados[] = ['item' => '', 'empresa' => '', 'pais_procedencia' => '', 'fecha_cosecha' => '', 'fecha_empaque' => '', 'fecha_vencimiento' => ''];
    }

    public function removeProductoImportado(int $index): void
    {
        unset($this->productosImportados[$index]);
        $this->productosImportados = array_values($this->productosImportados);
    }

    public function addEmpleado(): void
    {
        $this->empleados[] = $this->empleadoVacio();
    }

    public function removeEmpleado(int $index): void
    {
        unset($this->empleados[$index]);
        $this->empleados = array_values($this->empleados);
    }

    public function marcarChecklist(int $itemId, bool $conforme): void
    {
        // Si ya estaba marcado en ese mismo estado, un segundo click lo deja sin responder.
        $this->checklist[$itemId]['conforme'] = $this->checklist[$itemId]['conforme'] === $conforme
            ? null
            : $conforme;
    }

    protected function tieneOrganoleptico(): bool
    {
        return in_array($this->tipo, [
            Inspeccion::TIPO_MODULO,
            Inspeccion::TIPO_CUARTO_FRIO,
            Inspeccion::TIPO_AREAS_ABIERTAS,
        ]);
    }

    protected function reglasDatosGenerales(): array
    {
        $esAreasAbiertas = $this->tipo === Inspeccion::TIPO_AREAS_ABIERTAS;

        $reglas = [
            'fecha' => ['required', 'date'],
            'tipo_visita' => ['required', 'in:primera,reinspeccion,operativo'],
        ];

        if ($esAreasAbiertas) {
            $reglas['zona_texto'] = ['required', 'string', 'max:255'];
            $reglas['tolda'] = ['required', 'string', 'max:255'];
        } else {
            $reglas['zona_id'] = ['required', 'exists:zonas,id'];
            $reglas['modulo_id'] = ['required', 'exists:modulos,id'];
            $reglas['arrendatario'] = ['required', 'string', 'max:255'];
            $reglas['administrador'] = ['required', 'string', 'max:255'];
            $reglas['celular_correo'] = ['required', 'string', 'max:255'];
            $reglas['actividad_local'] = ['required', 'string', 'max:255'];
        }

        if ($this->tipo === Inspeccion::TIPO_RESTAURANTE) {
            $reglas['nombre_restaurante'] = ['required', 'string', 'max:255'];
        }

        if ($this->tipo === Inspeccion::TIPO_CUARTO_FRIO) {
            $reglas['cf_temperatura'] = ['required', 'numeric'];
            $reglas['cf_pallets_plastico'] = ['required', 'boolean'];
            $reglas['cf_aceptable'] = ['required', 'boolean'];
        }

        return $reglas;
    }

    protected function validarChecklistCompleto(): void
    {
        foreach ($this->checklist as $respuesta) {
            if ($respuesta['conforme'] === null) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'checklist' => 'Debes responder todos los puntos del checklist (Conforme / No conforme) antes de continuar.',
                ]);
            }
        }
    }

    public function continuarAFirmaArrendatario(): void
    {
        $this->validate($this->reglasDatosGenerales());
        $this->validarChecklistCompleto();

        $this->step = 2;
    }

    public function confirmarFirmaArrendatario(): void
    {
        $this->validate([
            'firma_arrendatario_nombre' => ['required', 'string', 'max:255'],
            'firma_arrendatario_base64' => ['required', 'string'],
        ], [
            'firma_arrendatario_base64.required' => 'Falta capturar la firma.',
        ]);

        $this->step = 3;
    }

    public function volver(): void
    {
        $this->step = max(1, $this->step - 1);
    }

    public function guardar()
    {
        $this->validate([
            'firma_representante_nombre' => ['required', 'string', 'max:255'],
        ]);

        $inspeccion = DB::transaction(function () {
            $inspeccion = Inspeccion::create([
                'tipo' => $this->tipo,
                'tipo_visita' => $this->tipo_visita,
                'user_id' => Auth::id(),
                'zona_id' => $this->zona_id,
                'zona_texto' => $this->zona_texto ?: null,
                'modulo_id' => $this->modulo_id,
                'fecha' => $this->fecha,
                'arrendatario' => $this->arrendatario,
                'administrador' => $this->administrador,
                'celular_correo' => $this->celular_correo,
                'actividad_local' => $this->actividad_local,
                'nombre_restaurante' => $this->nombre_restaurante ?: null,
                'tolda' => $this->tolda ?: null,
                'organoleptico_producto' => $this->tieneOrganoleptico() ? ($this->organoleptico_producto ?: null) : null,
                'organoleptico_olor_conforme' => $this->tieneOrganoleptico() ? $this->organoleptico_olor_conforme : null,
                'organoleptico_textura_conforme' => $this->tieneOrganoleptico() ? $this->organoleptico_textura_conforme : null,
                'organoleptico_color_conforme' => $this->tieneOrganoleptico() ? $this->organoleptico_color_conforme : null,
                'organoleptico_no_conformidad' => $this->tieneOrganoleptico() ? ($this->organoleptico_no_conformidad ?: null) : null,
                'cf_temperatura' => $this->cf_temperatura,
                'cf_pallets_plastico' => $this->cf_pallets_plastico,
                'cf_aceptable' => $this->cf_aceptable,
                'observaciones' => $this->observaciones ?: null,
                'firma_arrendatario_nombre' => $this->firma_arrendatario_nombre,
                'firma_arrendatario_cedula' => $this->firma_arrendatario_cedula ?: null,
                'firma_arrendatario_base64' => $this->firma_arrendatario_base64,
                'firma_representante_nombre' => $this->firma_representante_nombre,
                'firma_representante_base64' => null,
                'enviado_at' => now(),
            ]);

            foreach ($this->checklist as $itemId => $respuesta) {
                if ($respuesta['conforme'] === null) {
                    continue;
                }

                $inspeccion->checklistRespuestas()->create([
                    'checklist_item_id' => $itemId,
                    'conforme' => $respuesta['conforme'],
                ]);
            }

            foreach ($this->productosImportados as $producto) {
                if (blank($producto['item'])) {
                    continue;
                }

                $inspeccion->productosImportados()->create($producto);
            }

            foreach ($this->empleados as $empleado) {
                if (blank($empleado['nombre'])) {
                    continue;
                }

                $inspeccion->empleados()->create([
                    ...$empleado,
                    'fecha_vencimiento_carnet_verde' => $empleado['fecha_vencimiento_carnet_verde'] ?: null,
                    'fecha_vencimiento_carnet_blanco' => $empleado['fecha_vencimiento_carnet_blanco'] ?: null,
                ]);
            }

            return $inspeccion;
        });

        session()->flash('status', 'Inspección guardada correctamente.');

        return redirect()->route('inspecciones.show', $inspeccion);
    }

    public function render()
    {
        return view('livewire.inspeccion-form');
    }
}

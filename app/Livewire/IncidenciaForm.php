<?php

namespace App\Livewire;

use App\Models\ReporteIncidencia;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Component;

class IncidenciaForm extends Component
{
    public string $fecha_emision;
    public int $version = 1;
    public string $acontecimiento = '';
    public string $articulos_infringidos = '';
    public ?int $reporte_relacionado_id = null;

    public string $realizado_por = '';
    public string $discutido_con = '';
    public string $validado_por = '';

    public string $firma_realizado_base64 = '';
    public string $firma_discutido_base64 = '';
    public string $firma_validado_base64 = '';

    public function mount(): void
    {
        $this->fecha_emision = now()->format('Y-m-d');
    }

    #[Computed]
    public function codigoProvisional(): string
    {
        return ReporteIncidencia::siguienteCodigo();
    }

    #[Computed]
    public function reportesAnteriores()
    {
        return ReporteIncidencia::orderByDesc('id')->get();
    }

    public function guardar()
    {
        $this->validate([
            'fecha_emision' => ['required', 'date'],
            'acontecimiento' => ['required', 'string'],
            'articulos_infringidos' => ['nullable', 'string'],
            'reporte_relacionado_id' => ['nullable', 'exists:reportes_incidencia,id'],
            'realizado_por' => ['required', 'string', 'max:255'],
            'discutido_con' => ['required', 'string', 'max:255'],
            'validado_por' => ['required', 'string', 'max:255'],
            'firma_realizado_base64' => ['required', 'string'],
            'firma_discutido_base64' => ['required', 'string'],
            'firma_validado_base64' => ['required', 'string'],
        ], [
            'firma_realizado_base64.required' => 'Falta la firma de quien realiza el reporte.',
            'firma_discutido_base64.required' => 'Falta la firma de quien lo discute.',
            'firma_validado_base64.required' => 'Falta la firma de quien lo valida.',
        ]);

        $reporte = ReporteIncidencia::create([
            'codigo' => ReporteIncidencia::siguienteCodigo(),
            'version' => $this->version,
            'fecha_emision' => $this->fecha_emision,
            'user_id' => Auth::id(),
            'acontecimiento' => $this->acontecimiento,
            'articulos_infringidos' => $this->articulos_infringidos ?: null,
            'reporte_relacionado_id' => $this->reporte_relacionado_id,
            'realizado_por' => $this->realizado_por,
            'discutido_con' => $this->discutido_con,
            'validado_por' => $this->validado_por,
            'firma_realizado_base64' => $this->firma_realizado_base64,
            'firma_discutido_base64' => $this->firma_discutido_base64,
            'firma_validado_base64' => $this->firma_validado_base64,
        ]);

        session()->flash('status', "Reporte de incidencia {$reporte->codigo} guardado correctamente.");

        return redirect()->route('incidencias.show', $reporte);
    }

    public function render()
    {
        return view('livewire.incidencia-form');
    }
}

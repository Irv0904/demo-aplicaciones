<?php

namespace App\Livewire;

use App\Models\Modulo;
use App\Models\Zona;
use Livewire\Component;

class CatalogoZonas extends Component
{
    public string $nuevaZona = '';

    public ?int $moduloZonaId = null;
    public string $nuevoModulo = '';
    public string $nuevoModuloArrendatario = '';
    public string $nuevoModuloAdministrador = '';
    public string $nuevoModuloCelularCorreo = '';
    public string $nuevoModuloActividad = '';

    public ?int $editandoModuloId = null;
    public string $editArrendatario = '';
    public string $editAdministrador = '';
    public string $editCelularCorreo = '';
    public string $editActividad = '';

    public function mount(): void
    {
        abort_unless(auth()->user()->hasAnyRole(['tecnico', 'administrador']), 403);
    }

    public function agregarZona(): void
    {
        $this->validate(['nuevaZona' => ['required', 'string', 'max:255', 'unique:zonas,nombre']]);

        Zona::create(['nombre' => $this->nuevaZona]);

        $this->nuevaZona = '';
    }

    public function eliminarZona(Zona $zona): void
    {
        $zona->delete();
    }

    public function agregarModulo(): void
    {
        $this->validate([
            'moduloZonaId' => ['required', 'exists:zonas,id'],
            'nuevoModulo' => ['required', 'string', 'max:255'],
        ]);

        Modulo::create([
            'zona_id' => $this->moduloZonaId,
            'nombre' => $this->nuevoModulo,
            'arrendatario' => $this->nuevoModuloArrendatario ?: null,
            'administrador' => $this->nuevoModuloAdministrador ?: null,
            'celular_correo' => $this->nuevoModuloCelularCorreo ?: null,
            'actividad_local' => $this->nuevoModuloActividad ?: null,
        ]);

        $this->reset(['nuevoModulo', 'nuevoModuloArrendatario', 'nuevoModuloAdministrador', 'nuevoModuloCelularCorreo', 'nuevoModuloActividad']);
    }

    public function eliminarModulo(Modulo $modulo): void
    {
        $modulo->delete();
    }

    public function editarModulo(Modulo $modulo): void
    {
        $this->editandoModuloId = $modulo->id;
        $this->editArrendatario = $modulo->arrendatario ?? '';
        $this->editAdministrador = $modulo->administrador ?? '';
        $this->editCelularCorreo = $modulo->celular_correo ?? '';
        $this->editActividad = $modulo->actividad_local ?? '';
    }

    public function guardarEdicionModulo(): void
    {
        $modulo = Modulo::findOrFail($this->editandoModuloId);

        $modulo->update([
            'arrendatario' => $this->editArrendatario ?: null,
            'administrador' => $this->editAdministrador ?: null,
            'celular_correo' => $this->editCelularCorreo ?: null,
            'actividad_local' => $this->editActividad ?: null,
        ]);

        $this->editandoModuloId = null;
    }

    public function cancelarEdicionModulo(): void
    {
        $this->editandoModuloId = null;
    }

    public function render()
    {
        return view('livewire.catalogo-zonas', [
            'zonas' => Zona::with('modulos')->orderBy('nombre')->get(),
        ]);
    }
}

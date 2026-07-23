<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CarnetsPorVencerExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(private Collection $carnets)
    {
    }

    public function collection(): Collection
    {
        return $this->carnets;
    }

    public function headings(): array
    {
        return ['Nombre', 'Cédula', 'Tipo de carnet', 'Nave', 'Vencimiento', 'Días restantes', 'Estado'];
    }

    public function map($carnet): array
    {
        $dias = $carnet['dias_restantes'];

        return [
            $carnet['nombre'],
            $carnet['cedula'],
            $carnet['tipo'],
            $carnet['nave'],
            $carnet['fecha_vencimiento']->format('d/m/Y'),
            $dias,
            $dias < 0 ? 'Vencido' : 'Próximo a vencer',
        ];
    }
}

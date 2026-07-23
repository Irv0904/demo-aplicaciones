<?php

namespace Database\Seeders;

use App\Models\Modulo;
use App\Models\Zona;
use Illuminate\Database\Seeder;

class ZonaSeeder extends Seeder
{
    public function run(): void
    {
        $zonas = [
            'Volcán' => [
                'V-01' => ['arrendatario' => 'María Pérez', 'administrador' => 'María Pérez', 'celular_correo' => '6000-1001', 'actividad_local' => 'Venta de verduras'],
                'V-02' => ['arrendatario' => 'Carlos Ruiz', 'administrador' => 'Carlos Ruiz', 'celular_correo' => '6000-1002', 'actividad_local' => 'Venta de frutas'],
                'V-03' => ['arrendatario' => 'Ana Gómez', 'administrador' => 'Ana Gómez', 'celular_correo' => '6000-1003', 'actividad_local' => 'Venta de granos'],
            ],
            'Dolega' => [
                'D-01' => ['arrendatario' => 'Luis Herrera', 'administrador' => 'Luis Herrera', 'celular_correo' => '6000-2001', 'actividad_local' => 'Venta de verduras'],
                'D-02' => ['arrendatario' => 'Rosa Jiménez', 'administrador' => 'Rosa Jiménez', 'celular_correo' => '6000-2002', 'actividad_local' => 'Venta de lácteos'],
                'D-03' => ['arrendatario' => 'Pedro Santos', 'administrador' => 'Pedro Santos', 'celular_correo' => '6000-2003', 'actividad_local' => 'Venta de carnes'],
            ],
            'Cerro Punta' => [
                'CP-33 A' => ['arrendatario' => 'Fidel Smith', 'administrador' => 'Fidel Smith', 'celular_correo' => '6000-3001', 'actividad_local' => 'Venta de hortalizas'],
                'CP-034 A' => ['arrendatario' => 'Josefina Castro', 'administrador' => 'Josefina Castro', 'celular_correo' => '6000-3002', 'actividad_local' => 'Venta de flores'],
                'CP-035 A' => ['arrendatario' => 'Ricardo Vega', 'administrador' => 'Ricardo Vega', 'celular_correo' => '6000-3003', 'actividad_local' => 'Venta de tubérculos'],
            ],
            'El Ejido' => [
                'EJ-01' => ['arrendatario' => 'Marta Solís', 'administrador' => 'Marta Solís', 'celular_correo' => '6000-4001', 'actividad_local' => 'Venta de verduras'],
                'EJ-02' => ['arrendatario' => 'Jorge Batista', 'administrador' => 'Jorge Batista', 'celular_correo' => '6000-4002', 'actividad_local' => 'Restaurante'],
                'EJ-03' => ['arrendatario' => 'Elena Ríos', 'administrador' => 'Elena Ríos', 'celular_correo' => '6000-4003', 'actividad_local' => 'Venta de mariscos'],
            ],
        ];

        foreach ($zonas as $nombreZona => $modulos) {
            $zona = Zona::firstOrCreate(['nombre' => $nombreZona]);

            foreach ($modulos as $nombreModulo => $datos) {
                Modulo::firstOrCreate(
                    ['zona_id' => $zona->id, 'nombre' => $nombreModulo],
                    $datos
                );
            }
        }
    }
}

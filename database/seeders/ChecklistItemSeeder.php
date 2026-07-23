<?php

namespace Database\Seeders;

use App\Models\ChecklistItem;
use App\Models\Inspeccion;
use Illuminate\Database\Seeder;

class ChecklistItemSeeder extends Seeder
{
    public function run(): void
    {
        $porTipo = [
            Inspeccion::TIPO_MODULO => [
                'CONTROL DE ASEO GENERAL' => [
                    ['1.1', 'Instalaciones limpias.'],
                    ['1.3', 'Distribución adecuada del bien arrendado (ordenado).'],
                    ['1.4', 'Inexistencias de lugares que puedan constituir refugio para plagas.'],
                    ['1.5', 'Manejo adecuado de los desechos.'],
                    ['1.6', 'Materiales apropiados de equipos y estantería.'],
                    ['1.7', 'Correcto almacenamiento de insumos y equipos de limpieza.'],
                    ['1.8', 'Lugar apropiado para enseres personales.'],
                    ['1.9', 'Uñas cortas, cabello protegido. Sin joyería, etc.'],
                    ['2', 'Vestimenta apropiada y limpia.'],
                    ['2.3', 'Condiciones adecuadas de las estructuras.'],
                ],
                'CONTROL DE CALIDAD' => [
                    ['3.1', 'Productos separados del piso.'],
                    ['3.2', 'Calidad de los productos expuestos para la venta.'],
                    ['3.3', 'Utensilios y equipos limpios (pesas, cuchillos, etc.)'],
                    ['3.4', 'Correcta desinfección de las superficies.'],
                    ['3.5', 'Registro de fumigación (1 a 3 meses)'],
                    ['3.6', 'Almacenamiento adecuado de los productos dentro del bien arrendado.'],
                    ['3.7', 'Permiso de operación'],
                ],
            ],

            Inspeccion::TIPO_CUARTO_FRIO => [
                'CONTROL DE ASEO GENERAL' => [
                    ['1.1', 'Instalaciones limpias.'],
                    ['1.3', 'Distribución adecuada del bien arrendado (ordenado).'],
                    ['1.4', 'Inexistencias de lugares que puedan constituir refugio para plagas.'],
                    ['1.5', 'Manejo adecuado de los desechos.'],
                    ['1.6', 'Materiales apropiados de equipos y estantería.'],
                    ['1.7', 'Correcto almacenamiento de insumos y equipos de limpieza.'],
                    ['1.8', 'Lugar apropiado para enseres personales.'],
                    ['1.9', 'Uñas cortas, cabello protegido. Sin joyería, etc.'],
                    ['2', 'Vestimenta apropiada y limpia.'],
                    ['2.3', 'Condiciones adecuadas de las estructuras.'],
                ],
                'CONTROL DE CALIDAD' => [
                    ['3.1', 'Productos separados del piso.'],
                    ['3.2', 'Calidad de los productos expuestos para la venta.'],
                    ['3.3', 'Utensilios y equipos limpios (pesas, cuchillos, etc.)'],
                    ['3.4', 'Correcta desinfección de las superficies.'],
                    ['3.5', 'Registro de fumigación (1 a 3 meses)'],
                    ['3.6', 'Almacenamiento adecuado de los productos dentro del bien arrendado.'],
                    ['3.7', 'Permiso de operación'],
                ],
                'INSPECCIÓN DE CUARTO FRÍO' => [
                    [null, 'Instalaciones limpias'],
                    [null, 'Mercancía en orden (previniendo contaminación cruzada)'],
                ],
            ],

            Inspeccion::TIPO_RESTAURANTE => [
                'CONTROL DE ASEO GENERAL' => [
                    [null, 'Instalaciones limpias.'],
                    [null, 'Inexistencias de lugares que puedan constituir refugio para plagas.'],
                    [null, 'Manejo adecuado de los desechos.'],
                    [null, 'Materiales apropiados de equipos y estantería.'],
                    [null, 'Guantes'],
                    [null, 'Lavado de manos con frecuencia'],
                    [null, 'Correcto almacenamiento de insumos y equipos de limpieza.'],
                    [null, 'Lugar apropiado para enseres personales.'],
                    [null, 'Uñas cortas, cabello protegido. Sin joyería, etc.'],
                    [null, 'Vestimenta apropiada y limpia.'],
                ],
            ],

            Inspeccion::TIPO_CUARTOS_FRIOS_COMPARTIDOS => [
                'CONTROL DE CALIDAD' => [
                    [null, 'Instalaciones limpias.'],
                    [null, 'Materiales apropiados de equipos y estantería (pallet de plásticos).'],
                    [null, 'Productos no aptos para cuarto fríos.'],
                    [null, 'Vestimenta apropiada y limpia.'],
                    [null, 'Condiciones adecuadas de las estructuras (limpios, ordenados).'],
                    [null, 'Calidad de los productos expuestos para la venta dentro de estos.'],
                    [null, 'Almacenamiento adecuado de los alimentos.'],
                    [null, 'Presencia de contaminación cruzadas.'],
                ],
            ],

            Inspeccion::TIPO_AREAS_ABIERTAS => [
                'CONTROL DE ASEO GENERAL' => [
                    [null, 'Instalaciones limpias.'],
                    [null, 'Inexistencias de lugares que puedan constituir refugio para plagas.'],
                    [null, 'Manejo adecuado de los desechos.'],
                    [null, 'Materiales apropiados de equipos y estantería.'],
                    [null, 'Vestimenta apropiada y limpia.'],
                ],
                'CONTROL DE CALIDAD' => [
                    [null, 'Productos separados del piso.'],
                    [null, 'Calidad de los productos expuestos para la venta.'],
                    [null, 'Utensilios y equipos limpios (pesas, cuchillos, etc.)'],
                    [null, 'Aviso de operación'],
                ],
            ],
        ];

        foreach ($porTipo as $tipo => $secciones) {
            $orden = 0;
            foreach ($secciones as $seccion => $items) {
                foreach ($items as [$codigo, $descripcion]) {
                    ChecklistItem::firstOrCreate([
                        'tipo_inspeccion' => $tipo,
                        'seccion' => $seccion,
                        'descripcion' => $descripcion,
                    ], [
                        'codigo' => $codigo,
                        'orden' => $orden++,
                    ]);
                }
            }
        }
    }
}

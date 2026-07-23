<?php

namespace App\Http\Controllers;

use App\Exports\CarnetsPorVencerExport;
use App\Models\InspeccionEmpleado;
use App\Models\Modulo;
use App\Models\Zona;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReporteController extends Controller
{
    private const DIAS_ALERTA_CARNET = 30;

    public function carnets(): View
    {
        $todos = $this->todosLosCarnets();

        $proximos = $todos->filter(fn ($c) => $c['dias_restantes'] <= self::DIAS_ALERTA_CARNET);

        $resumenPorTipo = function (string $tipo) use ($todos) {
            $delTipo = $todos->filter(fn ($c) => $c['tipo'] === $tipo);

            return [
                'vencido' => $delTipo->filter(fn ($c) => $c['dias_restantes'] < 0)->count(),
                'proximo' => $delTipo->filter(fn ($c) => $c['dias_restantes'] >= 0 && $c['dias_restantes'] <= self::DIAS_ALERTA_CARNET)->count(),
                'bien' => $delTipo->filter(fn ($c) => $c['dias_restantes'] > self::DIAS_ALERTA_CARNET)->count(),
            ];
        };

        return view('reportes.carnets', [
            'carnetsVerde' => $proximos->filter(fn ($c) => $c['tipo'] === 'Manipulador (verde)')->values(),
            'carnetsBlanco' => $proximos->filter(fn ($c) => $c['tipo'] === 'Salud (blanco)')->values(),
            'resumenVerde' => $resumenPorTipo('Manipulador (verde)'),
            'resumenBlanco' => $resumenPorTipo('Salud (blanco)'),
            'diasAlerta' => self::DIAS_ALERTA_CARNET,
        ]);
    }

    public function carnetsExportar(): BinaryFileResponse
    {
        $proximos = $this->todosLosCarnets()->filter(fn ($c) => $c['dias_restantes'] <= self::DIAS_ALERTA_CARNET);

        // Verde primero, blanco después; dentro de cada grupo, el más urgente primero.
        $carnets = $proximos
            ->sortBy([
                fn ($c) => $c['tipo'] === 'Manipulador (verde)' ? 0 : 1,
                fn ($c) => $c['dias_restantes'],
            ])
            ->values();

        return Excel::download(
            new CarnetsPorVencerExport($carnets),
            'carnets-proximos-a-vencer-'.now()->format('Y-m-d').'.xlsx'
        );
    }

    /** Todos los carnets registrados (con fecha de vencimiento), sin importar cuánto falte. */
    private function todosLosCarnets()
    {
        $empleados = InspeccionEmpleado::with('inspeccion')
            ->where(function ($query) {
                $query->where(function ($q) {
                    $q->where('carnet_manipulador_verde', true)
                        ->whereNotNull('fecha_vencimiento_carnet_verde');
                })->orWhere(function ($q) {
                    $q->where('carnet_salud_blanco', true)
                        ->whereNotNull('fecha_vencimiento_carnet_blanco');
                });
            })
            ->orderByDesc('created_at')
            ->get();

        $carnets = collect();

        foreach ($empleados as $empleado) {
            if ($empleado->carnet_manipulador_verde && $empleado->fecha_vencimiento_carnet_verde) {
                $carnets->push([
                    'nombre' => $empleado->nombre,
                    'cedula' => $empleado->cedula,
                    'tipo' => 'Manipulador (verde)',
                    'fecha_vencimiento' => $empleado->fecha_vencimiento_carnet_verde,
                    'dias_restantes' => Carbon::today()->diffInDays($empleado->fecha_vencimiento_carnet_verde, false),
                    'nave' => optional($empleado->inspeccion->zona)->nombre ?? $empleado->inspeccion->zona_texto,
                ]);
            }

            if ($empleado->carnet_salud_blanco && $empleado->fecha_vencimiento_carnet_blanco) {
                $carnets->push([
                    'nombre' => $empleado->nombre,
                    'cedula' => $empleado->cedula,
                    'tipo' => 'Salud (blanco)',
                    'fecha_vencimiento' => $empleado->fecha_vencimiento_carnet_blanco,
                    'dias_restantes' => Carbon::today()->diffInDays($empleado->fecha_vencimiento_carnet_blanco, false),
                    'nave' => optional($empleado->inspeccion->zona)->nombre ?? $empleado->inspeccion->zona_texto,
                ]);
            }
        }

        // Un mismo empleado puede repetirse en varias inspecciones: nos quedamos con el registro más reciente por cédula + tipo de carnet.
        return $carnets
            ->unique(fn ($c) => $c['cedula'].'|'.$c['tipo'])
            ->sortBy('dias_restantes')
            ->values();
    }

    public function index(Request $request): View
    {
        $base = DB::table('inspeccion_checklist_respuestas')
            ->join('inspecciones', 'inspecciones.id', '=', 'inspeccion_checklist_respuestas.inspeccion_id');

        if ($request->filled('desde')) {
            $base->whereDate('inspecciones.fecha', '>=', $request->date('desde'));
        }

        if ($request->filled('hasta')) {
            $base->whereDate('inspecciones.fecha', '<=', $request->date('hasta'));
        }

        // Conforme = 1 punto, no conforme = 0 puntos.
        $puntos = DB::raw('SUM(CASE WHEN inspeccion_checklist_respuestas.conforme = 1 THEN 1 ELSE 0 END) as puntos_conformes');

        $statsPorModulo = (clone $base)
            ->whereNotNull('inspecciones.modulo_id')
            ->select(
                'inspecciones.modulo_id',
                DB::raw('COUNT(*) as total_puntos'),
                $puntos,
                DB::raw('COUNT(DISTINCT inspecciones.id) as total_inspecciones')
            )
            ->groupBy('inspecciones.modulo_id')
            ->get()
            ->keyBy('modulo_id');

        $statsPorAreaAbierta = (clone $base)
            ->whereNull('inspecciones.modulo_id')
            ->select(
                'inspecciones.zona_texto',
                DB::raw('COUNT(*) as total_puntos'),
                $puntos,
                DB::raw('COUNT(DISTINCT inspecciones.id) as total_inspecciones')
            )
            ->groupBy('inspecciones.zona_texto')
            ->get();

        $zonas = Zona::with(['modulos' => fn ($q) => $q->orderBy('nombre')])
            ->orderBy('nombre')
            ->get()
            ->map(function (Zona $zona) use ($statsPorModulo) {
                $modulos = $zona->modulos->map(function (Modulo $modulo) use ($statsPorModulo) {
                    $stat = $statsPorModulo->get($modulo->id);

                    $total = $stat->total_puntos ?? 0;
                    $conformes = $stat->puntos_conformes ?? 0;

                    return (object) [
                        'modulo' => $modulo,
                        'total_inspecciones' => $stat->total_inspecciones ?? 0,
                        'total_puntos' => $total,
                        'puntos_conformes' => $conformes,
                        'porcentaje' => $total > 0 ? round($conformes / $total * 100, 1) : null,
                    ];
                });

                $totalPuntosZona = $modulos->sum('total_puntos');
                $conformesZona = $modulos->sum('puntos_conformes');

                return (object) [
                    'zona' => $zona,
                    'modulos' => $modulos,
                    'total_inspecciones' => $modulos->sum('total_inspecciones'),
                    'porcentaje' => $totalPuntosZona > 0 ? round($conformesZona / $totalPuntosZona * 100, 1) : null,
                ];
            });

        $areasAbiertas = $statsPorAreaAbierta->map(function ($stat) {
            $total = $stat->total_puntos;
            $conformes = $stat->puntos_conformes;

            return (object) [
                'nombre' => $stat->zona_texto ?: 'Sin especificar',
                'total_inspecciones' => $stat->total_inspecciones,
                'porcentaje' => $total > 0 ? round($conformes / $total * 100, 1) : null,
            ];
        });

        return view('reportes.index', [
            'zonas' => $zonas,
            'areasAbiertas' => $areasAbiertas,
        ]);
    }
}

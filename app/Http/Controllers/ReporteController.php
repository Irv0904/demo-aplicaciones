<?php

namespace App\Http\Controllers;

use App\Models\Modulo;
use App\Models\Zona;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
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

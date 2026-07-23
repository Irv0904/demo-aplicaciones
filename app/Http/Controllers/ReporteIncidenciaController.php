<?php

namespace App\Http\Controllers;

use App\Models\ReporteIncidencia;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Spatie\LaravelPdf\Facades\Pdf;

class ReporteIncidenciaController extends Controller
{
    public function index(): View
    {
        $query = ReporteIncidencia::with('creador');

        if (! Auth::user()->hasAnyRole(['tecnico', 'administrador'])) {
            $query->where('user_id', Auth::id());
        }

        $reportes = $query->latest('fecha_emision')->paginate(15);

        return view('incidencias.index', ['reportes' => $reportes]);
    }

    public function create(): View
    {
        return view('incidencias.create');
    }

    public function show(ReporteIncidencia $incidencia): View
    {
        if (! Auth::user()->hasAnyRole(['tecnico', 'administrador']) && $incidencia->user_id !== Auth::id()) {
            abort(403);
        }

        $incidencia->load(['creador', 'reporteRelacionado']);

        return view('incidencias.show', ['reporte' => $incidencia]);
    }

    public function pdf(ReporteIncidencia $incidencia)
    {
        if (! Auth::user()->hasAnyRole(['tecnico', 'administrador']) && $incidencia->user_id !== Auth::id()) {
            abort(403);
        }

        $incidencia->load(['creador', 'reporteRelacionado']);

        return Pdf::view('pdf.incidencia', ['reporte' => $incidencia])
            ->format('a4')
            ->download("incidencia-{$incidencia->codigo}.pdf");
    }
}

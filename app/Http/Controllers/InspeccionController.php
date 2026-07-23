<?php

namespace App\Http\Controllers;

use App\Models\Inspeccion;
use App\Models\Zona;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\LaravelPdf\Facades\Pdf;

class InspeccionController extends Controller
{
    public function index(Request $request): View
    {
        $query = Inspeccion::with(['zona', 'modulo', 'inspector']);

        if (! Auth::user()->hasAnyRole(['tecnico', 'administrador'])) {
            $query->where('user_id', Auth::id());
        }

        if ($request->filled('zona_id')) {
            $query->where('zona_id', $request->integer('zona_id'));
        }

        if ($request->filled('modulo_id')) {
            $query->where('modulo_id', $request->integer('modulo_id'));
        }

        if ($request->filled('tipo')) {
            $query->where('tipo', $request->string('tipo'));
        }

        if ($request->filled('desde')) {
            $query->whereDate('fecha', '>=', $request->date('desde'));
        }

        if ($request->filled('hasta')) {
            $query->whereDate('fecha', '<=', $request->date('hasta'));
        }

        $inspecciones = $query->latest('fecha')->paginate(15)->withQueryString();

        return view('inspecciones.index', [
            'inspecciones' => $inspecciones,
            'zonas' => Zona::orderBy('nombre')->get(),
        ]);
    }

    public function create(string $tipo): View
    {
        if (! array_key_exists($tipo, Inspeccion::TIPOS)) {
            abort(404);
        }

        return view('inspecciones.create', ['tipo' => $tipo]);
    }

    public function show(Inspeccion $inspeccion): View
    {
        if (! Auth::user()->hasAnyRole(['tecnico', 'administrador']) && $inspeccion->user_id !== Auth::id()) {
            abort(403);
        }

        $inspeccion->load(['inspector', 'zona', 'modulo', 'checklistRespuestas.checklistItem', 'productosImportados', 'empleados']);

        return view('inspecciones.show', ['inspeccion' => $inspeccion]);
    }

    public function pdf(Inspeccion $inspeccion)
    {
        if (! Auth::user()->hasAnyRole(['tecnico', 'administrador']) && $inspeccion->user_id !== Auth::id()) {
            abort(403);
        }

        $inspeccion->load(['inspector', 'zona', 'modulo', 'checklistRespuestas.checklistItem', 'productosImportados', 'empleados']);

        return Pdf::view('pdf.inspeccion', ['inspeccion' => $inspeccion])
            ->format('a4')
            ->download("inspeccion-{$inspeccion->id}.pdf");
    }
}

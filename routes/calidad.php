<?php

use App\Http\Controllers\InspeccionController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\ReporteIncidenciaController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified', '2fa'])->group(function () {
    Route::get('/inspecciones', [InspeccionController::class, 'index'])->name('inspecciones.index');
    Route::get('/inspecciones/crear/{tipo}', [InspeccionController::class, 'create'])->name('inspecciones.create');
    Route::get('/inspecciones/{inspeccion}', [InspeccionController::class, 'show'])->name('inspecciones.show');
    Route::get('/inspecciones/{inspeccion}/pdf', [InspeccionController::class, 'pdf'])->name('inspecciones.pdf');

    Route::get('/incidencias', [ReporteIncidenciaController::class, 'index'])->name('incidencias.index');
    Route::get('/incidencias/crear', [ReporteIncidenciaController::class, 'create'])->name('incidencias.create');
    Route::get('/incidencias/{incidencia}', [ReporteIncidenciaController::class, 'show'])->name('incidencias.show');
    Route::get('/incidencias/{incidencia}/pdf', [ReporteIncidenciaController::class, 'pdf'])->name('incidencias.pdf');
});

Route::middleware(['auth', 'verified', '2fa', 'role:tecnico|administrador'])->group(function () {
    Route::view('/catalogos', 'catalogos.index')->name('catalogos.index');
    Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
    Route::get('/reportes/carnets', [ReporteController::class, 'carnets'])->name('reportes.carnets');
    Route::get('/reportes/carnets/exportar', [ReporteController::class, 'carnetsExportar'])->name('reportes.carnets.exportar');
});

Route::middleware(['auth', 'verified', '2fa', 'role:tecnico'])->group(function () {
    Route::view('/usuarios', 'usuarios.index')->name('usuarios.index');
});

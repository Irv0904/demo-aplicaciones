<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inspeccion_empleados', function (Blueprint $table) {
            $table->date('fecha_vencimiento_carnet_verde')->nullable()->after('carnet_manipulador_verde');
            $table->date('fecha_vencimiento_carnet_blanco')->nullable()->after('carnet_salud_blanco');
        });
    }

    public function down(): void
    {
        Schema::table('inspeccion_empleados', function (Blueprint $table) {
            $table->dropColumn(['fecha_vencimiento_carnet_verde', 'fecha_vencimiento_carnet_blanco']);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('modulos', function (Blueprint $table) {
            $table->string('arrendatario')->nullable()->after('nombre');
            $table->string('administrador')->nullable()->after('arrendatario');
            $table->string('celular_correo')->nullable()->after('administrador');
            $table->string('actividad_local')->nullable()->after('celular_correo');
        });
    }

    public function down(): void
    {
        Schema::table('modulos', function (Blueprint $table) {
            $table->dropColumn(['arrendatario', 'administrador', 'celular_correo', 'actividad_local']);
        });
    }
};

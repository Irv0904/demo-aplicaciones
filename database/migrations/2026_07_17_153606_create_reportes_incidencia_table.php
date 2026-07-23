<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reportes_incidencia', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique(); // RE-XXX
            $table->unsignedInteger('version')->default(1);
            $table->date('fecha_emision');
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); // inspector que crea

            $table->text('acontecimiento');
            $table->text('articulos_infringidos')->nullable();
            $table->foreignId('reporte_relacionado_id')->nullable()->constrained('reportes_incidencia')->nullOnDelete();

            $table->string('realizado_por')->nullable();
            $table->string('discutido_con')->nullable();
            $table->string('validado_por')->nullable();
            $table->longText('firma_realizado_base64')->nullable();
            $table->longText('firma_discutido_base64')->nullable();
            $table->longText('firma_validado_base64')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reportes_incidencia');
    }
};

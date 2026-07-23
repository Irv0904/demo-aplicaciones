<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('checklist_items', function (Blueprint $table) {
            $table->id();
            $table->string('tipo_inspeccion'); // modulo, cuarto_frio, restaurante, cuartos_frios_compartidos, areas_abiertas
            $table->string('seccion'); // ej. CONTROL DE ASEO GENERAL, CONTROL DE CALIDAD
            $table->string('codigo')->nullable(); // ej. 1.1, 1.3, 3.7
            $table->string('descripcion');
            $table->unsignedInteger('orden')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('checklist_items');
    }
};

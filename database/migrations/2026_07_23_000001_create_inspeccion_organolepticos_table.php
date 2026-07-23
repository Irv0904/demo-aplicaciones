<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inspeccion_organolepticos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inspeccion_id')->constrained('inspecciones')->cascadeOnDelete();
            $table->string('producto')->nullable();
            $table->boolean('olor_conforme')->nullable();
            $table->boolean('textura_conforme')->nullable();
            $table->boolean('color_conforme')->nullable();
            $table->string('no_conformidad')->nullable();
            $table->timestamps();
        });

        DB::table('inspecciones')
            ->whereNotNull('organoleptico_producto')
            ->orWhereNotNull('organoleptico_olor_conforme')
            ->orWhereNotNull('organoleptico_textura_conforme')
            ->orWhereNotNull('organoleptico_color_conforme')
            ->orWhereNotNull('organoleptico_no_conformidad')
            ->select('id', 'organoleptico_producto', 'organoleptico_olor_conforme', 'organoleptico_textura_conforme', 'organoleptico_color_conforme', 'organoleptico_no_conformidad')
            ->orderBy('id')
            ->get()
            ->each(function ($inspeccion) {
                DB::table('inspeccion_organolepticos')->insert([
                    'inspeccion_id' => $inspeccion->id,
                    'producto' => $inspeccion->organoleptico_producto,
                    'olor_conforme' => $inspeccion->organoleptico_olor_conforme,
                    'textura_conforme' => $inspeccion->organoleptico_textura_conforme,
                    'color_conforme' => $inspeccion->organoleptico_color_conforme,
                    'no_conformidad' => $inspeccion->organoleptico_no_conformidad,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });

        Schema::table('inspecciones', function (Blueprint $table) {
            $table->dropColumn([
                'organoleptico_producto',
                'organoleptico_olor_conforme',
                'organoleptico_textura_conforme',
                'organoleptico_color_conforme',
                'organoleptico_no_conformidad',
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('inspecciones', function (Blueprint $table) {
            $table->string('organoleptico_producto')->nullable();
            $table->boolean('organoleptico_olor_conforme')->nullable();
            $table->boolean('organoleptico_textura_conforme')->nullable();
            $table->boolean('organoleptico_color_conforme')->nullable();
            $table->string('organoleptico_no_conformidad')->nullable();
        });

        Schema::dropIfExists('inspeccion_organolepticos');
    }
};

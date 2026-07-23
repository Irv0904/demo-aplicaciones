<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inspecciones', function (Blueprint $table) {
            $table->id();
            $table->string('tipo'); // modulo, cuarto_frio, restaurante, cuartos_frios_compartidos, areas_abiertas
            $table->string('tipo_visita'); // primera, reinspeccion, operativo
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); // supervisor/inspector
            $table->foreignId('zona_id')->constrained('zonas');
            $table->foreignId('modulo_id')->nullable()->constrained('modulos');

            $table->date('fecha');
            $table->string('arrendatario')->nullable();
            $table->string('administrador')->nullable();
            $table->string('celular_correo')->nullable();
            $table->string('actividad_local')->nullable();
            $table->string('nombre_restaurante')->nullable();
            $table->string('tolda')->nullable();

            // Propiedades organolépticas
            $table->boolean('organoleptico_olor_conforme')->nullable();
            $table->boolean('organoleptico_textura_conforme')->nullable();
            $table->boolean('organoleptico_color_conforme')->nullable();
            $table->string('organoleptico_no_conformidad')->nullable(); // insectos, hongos, gusanos, etc.

            // Exclusivos cuarto frío
            $table->decimal('cf_temperatura', 5, 2)->nullable();
            $table->boolean('cf_pallets_plastico')->nullable();
            $table->boolean('cf_aceptable')->nullable();

            $table->text('observaciones')->nullable();

            // Firmas
            $table->string('firma_arrendatario_nombre')->nullable();
            $table->string('firma_arrendatario_cedula')->nullable();
            $table->longText('firma_arrendatario_base64')->nullable();
            $table->string('firma_representante_nombre')->nullable();
            $table->longText('firma_representante_base64')->nullable();

            $table->timestamp('enviado_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inspecciones');
    }
};

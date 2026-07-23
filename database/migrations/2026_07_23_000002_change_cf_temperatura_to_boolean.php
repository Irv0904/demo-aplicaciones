<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inspecciones', function (Blueprint $table) {
            $table->dropColumn('cf_temperatura');
        });

        Schema::table('inspecciones', function (Blueprint $table) {
            $table->boolean('cf_temperatura_conforme')->nullable()->after('modulo_id');
        });
    }

    public function down(): void
    {
        Schema::table('inspecciones', function (Blueprint $table) {
            $table->dropColumn('cf_temperatura_conforme');
        });

        Schema::table('inspecciones', function (Blueprint $table) {
            $table->decimal('cf_temperatura', 5, 2)->nullable();
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inspecciones', function (Blueprint $table) {
            $table->dropColumn(['cf_temperatura_conforme', 'cf_pallets_plastico']);
        });
    }

    public function down(): void
    {
        Schema::table('inspecciones', function (Blueprint $table) {
            $table->boolean('cf_temperatura_conforme')->nullable();
            $table->boolean('cf_pallets_plastico')->nullable();
        });
    }
};

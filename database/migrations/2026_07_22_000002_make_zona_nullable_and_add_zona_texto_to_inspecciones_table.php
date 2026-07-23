<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inspecciones', function (Blueprint $table) {
            $table->foreignId('zona_id')->nullable()->change();
            $table->string('zona_texto')->nullable()->after('zona_id');
        });
    }

    public function down(): void
    {
        Schema::table('inspecciones', function (Blueprint $table) {
            $table->dropColumn('zona_texto');
            $table->foreignId('zona_id')->nullable(false)->change();
        });
    }
};

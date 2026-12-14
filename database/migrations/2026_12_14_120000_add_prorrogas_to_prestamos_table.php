<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // agrega la cantidad de prorrogas utilizadas
    public function up(): void
    {
        Schema::table('prestamos', function (Blueprint $table) {
            $table->integer('prorrogas')->default(0);
        });
    }

    // elimina la columna al revertir la migracion
    public function down(): void
    {
        Schema::table('prestamos', function (Blueprint $table) {
            $table->dropColumn('prorrogas');
        });
    }
};

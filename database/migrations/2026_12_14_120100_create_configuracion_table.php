<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // crea la tabla de configuracion del sistema
    public function up(): void
    {
        Schema::create('configuracion', function (Blueprint $table) {
            $table->string('clave', 50)->primary();
            $table->integer('valor');
        });
    }

    // elimina la tabla al revertir la migracion
    public function down(): void
    {
        Schema::dropIfExists('configuracion');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prestamo_detalle', function (Blueprint $table) {

            $table->integer('prestamo_id');
            $table->integer('equipo_id');
            $table->dateTime('fecha_devolucion')->nullable();

            $table->primary(['prestamo_id', 'equipo_id']);
            $table->foreign('prestamo_id')->references('id')->on('prestamos');
            $table->foreign('equipo_id')->references('id')->on('equipos');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prestamo_detalle');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prestamos', function (Blueprint $table) {


            $table->integer('id')->autoIncrement();
            $table->integer('usuario_id');
            $table->integer('operador_id');
            $table->string('estado', 30);
            $table->dateTime('fecha_inicio');
            $table->dateTime('fecha_fin');

            $table->foreign('usuario_id')->references('id')->on('usuarios');
            $table->foreign('operador_id')->references('id')->on('usuarios');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prestamos');
    }
};
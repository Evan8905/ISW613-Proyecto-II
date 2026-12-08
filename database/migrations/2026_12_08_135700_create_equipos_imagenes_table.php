<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipo_imagenes', function (Blueprint $table) {

            $table->integer('id')->autoIncrement();
            $table->integer('equipo_id');
            $table->string('ruta', 255);

            $table->foreign('equipo_id')->references('id')->on('equipos');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipo_imagenes');
    }
};
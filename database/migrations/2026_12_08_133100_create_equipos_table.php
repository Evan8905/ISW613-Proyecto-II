<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipos', function (Blueprint $table) {

            $table->integer('id')->autoIncrement();
            $table->integer('categoria_id');
            $table->string('codigo', 50)->unique();
            $table->string('nombre', 150);
            $table->string('estado', 30);
            $table->integer('version')->default(1);
            $table->dateTime('eliminado_en')->nullable();

            $table->foreign('categoria_id')->references('id')->on('categorias');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipos');
    }
};
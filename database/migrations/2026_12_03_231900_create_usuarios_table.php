<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->integer('id')->autoIncrement();
            $table->integer('rol_id');
            $table->string('nombre', 100);
            $table->string('correo', 150)->unique();
            $table->string('password_hash', 255);
            $table->boolean('estado')->default(true);
            $table->integer('intentos_fallidos')->default(0);

            $table->foreign('rol_id')->references('id')->on('roles');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proveedores', function (Blueprint $table) {

            $table->integer('id')->autoIncrement();
            $table->string('nombre', 150);
            $table->string('contacto', 255);
            $table->text('informacion_general')->nullable();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proveedores');
    }
};
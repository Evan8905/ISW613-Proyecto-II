<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bitacora', function (Blueprint $table) {

// CREATE TABLE bitacora (
//     id INT PRIMARY KEY NOT NULL AUTO_INCREMENT,
//     usuario_id INT NOT NULL,
//     accion VARCHAR(100) NOT NULL,
//     entidad VARCHAR (100) NOT NULL,
//     entidad_id INT NULL,
//     valores_antes JSON NULL,
//     valores_despues JSON NULL,
//     creado_en DATETIME NOT NULL,

//     FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
// );
            $table->integer('id')->autoIncrement();
            $table->integer('usuario_id');
            $table->string('accion', 100);
            $table->string('entidad', 100);
            $table->integer('entidad_id')->nullable();
            $table->json('valores_antes')->nullable();
            $table->json('valores_despues')->nullable();
            $table->dateTime('creado_en');

            $table->foreign('usuario_id')->references('id')->on('usuarios');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bitacora');
    }
};
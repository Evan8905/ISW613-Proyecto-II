<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rol_permiso', function (Blueprint $table) {
            $table->integer('rol_id');
            $table->integer('permiso_id');

            $table->primary(['rol_id', 'permiso_id']);
            $table->foreign('rol_id')->references('id')->on('roles');
            $table->foreign('permiso_id')->references('id')->on('permisos');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rol_permiso');
    }
};
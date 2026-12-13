<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestamos extends Model
{
    // indica la tabla que utiliza el modelo
    protected $table = 'prestamos';

    // indica que la tabla no usa created_at ni updated_at
    public $timestamps = false;

    // indica los campos que se pueden guardar con create
    protected $fillable = [
        'usuario_id',
        'operador_id',
        'estado',
        'fecha_inicio',
        'fecha_fin',
    ];
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestamos extends Model
{
    // la tabla indica la tabla que usa el modelo Prestamos
    protected $table = 'prestamos';

    // la tabla no tiene created_at ni updated_at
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

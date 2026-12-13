<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrestamoDetalle extends Model
{
    // indica la tabla que utiliza el modelo
    protected $table = 'prestamo_detalle';

    // la tabla no tiene las columnas created_at ni updated_at
    public $timestamps = false;

    // indica los campos que se pueden guardar con create
    protected $fillable = [
        'prestamo_id',
        'equipo_id',
        'fecha_devolucion',
    ];
}
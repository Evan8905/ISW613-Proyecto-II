<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    // indica la tabla que usa el modelo
    protected $table = 'proveedores';

    // la tabla no tiene created_at ni updated_at
    public $timestamps = false;

    // campos que se pueden guardar desde el formulario
    protected $fillable = ['nombre', 'contacto', 'informacion_general'];
}


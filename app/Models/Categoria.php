<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    // la tabla indica la tabla que usa el modelo Categoria
    protected $table = 'categorias';

    public $timestamps = false;

    protected $fillable = ['nombre', 'dias_max_prestamo', 'eliminado_en'];
}
    
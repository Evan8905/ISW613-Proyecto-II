<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Equipo extends Model
{
    use SoftDeletes;

    protected $table = 'equipos';

    public $timestamps = false;

    const DELETED_AT = 'eliminado_en';

    protected $fillable = [
        'categoria_id',
        'codigo',
        'nombre',
        'estado'
    ];

    // Relación con categoría
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    // Relación con imágenes
    public function imagenes()
    {
        return $this->hasMany(EquipoImagen::class, 'equipo_id');
    }
}
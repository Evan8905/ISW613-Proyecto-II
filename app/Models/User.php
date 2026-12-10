<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// campos que laravel permite asignar en bloque al crear o actualizar una cuenta
#[Fillable(['nombre', 'correo', 'password_hash', 'rol_id', 'estado'])]
// excluye el hash de las representaciones serializadas del usuario
#[Hidden(['password_hash', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    // identificador del rol administrador en la tabla roles del proyecto
    public const ADMIN_ROLE_ID = 1;

    // usa la tabla del esquema existente en la conexion configurada en laravel
    protected $table = 'usuarios';

    // la tabla usuarios carece de created_at y updated_at
    public $timestamps = false;

    // indica al proveedor de autenticacion donde esta el hash
    protected $authPasswordName = 'password_hash';

    // Define la columna utilizada por Laravel para la funcionalidad de recordar sesión
    protected $rememberTokenName = 'remember_token';

    /** convierte el rol y el estado al leerlos y protege las asignaciones del hash desde el modelo */
    protected function casts(): array
    {
        return [
            'password_hash' => 'hashed',
            'estado' => 'boolean',
            'rol_id' => 'integer',
        ];
    }
}

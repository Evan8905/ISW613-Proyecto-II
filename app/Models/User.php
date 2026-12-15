<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// campos que laravel permite asignar en bloque
#[Fillable(['nombre', 'correo', 'password_hash', 'rol_id', 'estado'])]

// excluye información sensible de las representaciones serializadas
#[Hidden(['password_hash', 'remember_token'])]

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ADMIN_ROLE_ID = 1;

    protected $table = 'usuarios';

    public $timestamps = false;

    protected $authPasswordName = 'password_hash';

    protected $rememberTokenName = 'remember_token';

    protected function casts(): array
    {
        return [
            'password_hash' => 'hashed',
            'estado' => 'boolean',
            'rol_id' => 'integer',
        ];
    }

    // Obtiene el rol asignado al usuario.
    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class, 'rol_id');
    }

    // Verifica si el usuario activo tiene el permiso solicitado.
    public function tienePermiso(string $clave): bool
    {
        if (!$this->estado || !$this->rol) {
            return false;
        }

        return $this->rol->permisos()
            ->where('permisos.clave', $clave)
            ->exists();
    }
}
<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */


    //define los permisos cuando laravel inicia la aplicacion
    public function boot(): void
    {
        //permite gestionar usuarios solo a un administrador activo
        //equivale a la comprobacion de administrador activo del proyecto i
        Gate::define('gestionar-usuarios', fn(User $user): 
        bool => $user->estado && $user->rol_id === User::ADMIN_ROLE_ID);

        // define el permiso que comprueban las rutas de categorias
        // laravel pasa el usuario de la sesion y la regla comprueba su estado y rol
        Gate::define('gestionar-categorias',fn(User $user): 
        bool => $user->estado && $user->rol_id === User::ADMIN_ROLE_ID
        );

        // permite gestionar proveedores solo a un administrador activo
        Gate::define('gestionar-proveedores',fn(User $user):
         bool => $user->estado && $user->rol_id === User::ADMIN_ROLE_ID
        );

        // Permite gestionar equipos únicamente a un administrador activo.
        Gate::define('gestionar-equipos', fn(User $user):
            bool => $user->estado && $user->rol_id === User::ADMIN_ROLE_ID
        );

        // Permite consultar equipos a administradores y operadores activos.
        Gate::define('consultar-equipos', fn(User $user):
            bool => $user->estado && in_array(
                (int) $user->rol_id,
                [User::ADMIN_ROLE_ID, 2],
                true
            )
        );

        // permite consultar reportes al administrador activo
        Gate::define('consultar-reportes', fn(User $user): bool =>
            $user->estado && $user->rol_id === User::ADMIN_ROLE_ID
        );

        // Utilizar Bootstrap 5 para los controles de paginación.
        Paginator::useBootstrapFive();

    }
}

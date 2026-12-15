<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    // Define los permisos cuando Laravel inicia la aplicación.
    public function boot(): void
    {
        // Permite gestionar usuarios.
        Gate::define('gestionar-usuarios', fn(User $user): bool =>
            $user->tienePermiso('usuarios.gestionar')
        );

        // Permite gestionar categorías.
        Gate::define('gestionar-categorias', fn(User $user): bool =>
            $user->tienePermiso('categorias.gestionar')
        );

        // Permite gestionar proveedores.
        Gate::define('gestionar-proveedores', fn(User $user): bool =>
            $user->tienePermiso('proveedores.gestionar')
        );

        // Permite gestionar equipos.
        Gate::define('gestionar-equipos', fn(User $user): bool =>
            $user->tienePermiso('equipos.gestionar')
        );

        // Permite consultar equipos.
        Gate::define('consultar-equipos', fn(User $user): bool =>
            $user->tienePermiso('equipos.consultar')
        );

        // Permite gestionar préstamos.
        Gate::define('gestionar-prestamos', fn(User $user): bool =>
            $user->tienePermiso('prestamos.gestionar')
        );

        // Permite consultar préstamos.
        Gate::define('consultar-prestamos', fn(User $user): bool =>
            $user->tienePermiso('prestamos.consultar')
        );

        // Permite consultar reportes.
        Gate::define('consultar-reportes', fn(User $user): bool =>
            $user->tienePermiso('reportes.consultar')
        );

        // Permite consultar el calendario de disponibilidad.
        Gate::define('consultar-calendario', fn(User $user): bool =>
            $user->tienePermiso('calendario.consultar')
        );

        // Utilizar Bootstrap 5 para los controles de paginación.
        Paginator::useBootstrapFive();
    }
}
<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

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
    public function boot(): void
    {
        // equivale a la comprobacion de administrador activo del proyecto i
        Gate::define('gestionar-usuarios', fn(User $user): bool => $user->estado && $user->rol_id === User::ADMIN_ROLE_ID);

        Gate::define(
            'gestionar-categorias',
            fn(User $user): bool =>
                $user->estado && $user->rol_id === User::ADMIN_ROLE_ID
        );

    }
}

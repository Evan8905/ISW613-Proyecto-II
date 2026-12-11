<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class VerificarUsuarioActivo
{
    public function handle(Request $request, Closure $next): Response
    {
        // Verifica que la cuenta del usuario esté activa
        if ($request->user() && !$request->user()->estado) {

            // Cierra la sesión e invalida el token de Recordarme
            Auth::logout();

            // Invalida la sesión actual
            $request->session()->invalidate();

            // Regenera el token CSRF
            $request->session()->regenerateToken();

            // Redirecciona al login con un mensaje de error
            return redirect()->route('login')->withErrors([
                'correo' => 'La cuenta se encuentra deshabilitada.',
            ]);
        }

        // Permite continuar si el usuario está activo
        return $next($request);
    }
}
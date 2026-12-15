<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // Mostrar la pantalla de inicio de sesión
    public function showLogin()
    {
        return view('auth.login');
    }

    // Procesar el inicio de sesión
    public function login(Request $request)
    {
        // Validar los campos recibidos
        $request->validate([
            'correo' => ['required', 'email', 'max:150'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        // Limitar los intentos de autenticación
        $key = Str::lower($request->correo).'|'.$request->ip();
        // Se establece un ratelimiter de 5 intentos, despues de eso el sistema se bloquea 60 segundos
        if (RateLimiter::tooManyAttempts($key, 3)) { //Se bajo a 3 para pruebas
            return back()->withErrors([
                'correo' => 'Demasiados intentos. Intente nuevamente en '
                    .RateLimiter::availableIn($key).' segundos.',
            ])->onlyInput('correo');
        }

        // Buscar el usuario por correo
        $user = User::where('correo', $request->correo)->first();

        // Validar credenciales
        if (!$user || !Hash::check($request->password, $user->password_hash)) {
            //RateLimiter es una funcionalidad nativa de laravel que combina ip y el correo del usuario que estamos usando, 
            //De momento si el usuario ingresa 5 veces mal sus credenciales se bloquea por 60 segundos
            RateLimiter::hit($key, 60);

            if ($user) {
                $user->increment('intentos_fallidos');
            }

            return back()->withErrors([
                'correo' => 'Correo o contraseña incorrectos.',
            ])->onlyInput('correo');
        }

        // Verificar que el usuario esté activo
        if (!$user->estado) {
            return back()->withErrors([
                'correo' => 'La cuenta se encuentra deshabilitada.',
            ])->onlyInput('correo');
        }

        // Reiniciar el contador de intentos fallidos
        $user->intentos_fallidos = 0;
        $user->save();

        RateLimiter::clear($key);

        // Autenticar al usuario
        Auth::login($user, $request->boolean('remember'));

        // Regenerar la sesión por seguridad
        $request->session()->regenerate();

        // Redireccionar al home
        return redirect()->intended(route('dashboard'));
    }

    // Cerrar sesión
    public function logout(Request $request)
    {
        Auth::logout();

        // Invalidar la sesión actual
        $request->session()->invalidate();

        // Regenerar el token CSRF
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
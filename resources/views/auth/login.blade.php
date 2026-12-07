
@extends('layouts.app')

@section('title', 'Iniciar sesión | SIGEL')

@section('styles')
<style>
    body {
        background-color: #292929;
        min-height: 100vh;
        font-family: Arial, sans-serif;
    }

    .login-container {
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 30px;
    }

    .login-card {
        width: 100%;
        max-width: 1150px;
        min-height: 650px;
        display: flex;
        overflow: hidden;
        border-radius: 6px;
        box-shadow: 0 5px 25px rgba(0,0,0,.25);
    }

    .login-left {
        width: 50%;
        background: #3e3e3e;
        color: white;
        padding: 70px 90px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .login-right {
        width: 50%;
        background: linear-gradient(
            110deg,
            #ff7517,
            #e52b60,
            #b13e96
        );
        color: white;
        padding: 90px;
        display: flex;
        align-items: center;
    }

    .login-logo {
        width: 150px;
        height: 100px;
        object-fit: contain;
        margin-bottom: 20px;
    }

    .login-title {
        font-size: 28px;
        font-weight: bold;
        margin-bottom: 65px;
    }

    .login-input {
        background: transparent;
        color: white;
        border: 1px solid #aaa;
        padding: 12px;
    }

    .login-input:focus {
        background: #353535;
        color: white;
        border-color: #e74383;
        box-shadow: 0 0 0 .2rem rgba(231,67,131,.2);
    }

    .login-input::placeholder {
        color: #bbb;
    }

    .login-button {
        background: linear-gradient(100deg, #ff7517, #b13e96);
        border: none;
        color: white;
        padding: 13px;
        font-weight: bold;
    }

    .login-button:hover {
        color: white;
        opacity: .9;
    }

    .login-right h2 {
        font-size: 28px;
        font-weight: bold;
        margin-bottom: 30px;
    }

    .login-right p {
        line-height: 1.7;
        font-size: 16px;
    }

    @media (max-width: 768px) {
        .login-container {
            padding: 15px;
        }

        .login-card {
            flex-direction: column;
        }

        .login-left,
        .login-right {
            width: 100%;
            padding: 40px 25px;
        }

        .login-title {
            margin-bottom: 35px;
            font-size: 24px;
        }

        .login-right {
            min-height: 250px;
        }
    }
</style>
@endsection

@section('content')

<div class="login-container">

    <div class="login-card">

        {{-- PANEL IZQUIERDO --}}
        <div class="login-left">

            <div class="text-center">

                <img
                    src="https://mdbcdn.b-cdn.net/img/Photos/new-templates/bootstrap-login-form/lotus.webp"
                    class="login-logo"
                    alt="Logo SIGEL">

                <h1 class="login-title">
                    Bienvenido a SIGEL
                </h1>

            </div>

            <p class="mb-4">
                Inicie sesión para acceder al sistema
            </p>

            {{-- ERRORES --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            {{-- FORMULARIO --}}
            <form method="POST" action="{{ route('login.submit') }}">

                @csrf

                <div class="mb-4">

                    <input
                        type="email"
                        name="correo"
                        class="form-control login-input"
                        placeholder="Correo electrónico"
                        value="{{ old('correo') }}"
                        required
                        autofocus>

                </div>

                <div class="mb-4">

                    <input
                        type="password"
                        name="password"
                        class="form-control login-input"
                        placeholder="Contraseña"
                        required>

                </div>

                <div class="form-check mb-4">

                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                        class="form-check-input"
                        id="remember">

                    <label class="form-check-label" for="remember">
                        Recordar sesión
                    </label>

                </div>

                <button
                    type="submit"
                    class="btn login-button w-100 mb-4">

                    INICIAR SESIÓN

                </button>

            </form>

            <div class="text-center text-secondary">
                Sistema de Gestión de Equipos y Préstamos
            </div>

        </div>

        {{-- PANEL DERECHO --}}
        <div class="login-right">

            <div>

                <h2>
                    Gestionamos recursos,
                    facilitamos oportunidades.
                </h2>

                <p>
                    SIGEL permite administrar equipos,
                    controlar préstamos y mantener
                    organizada la gestión de recursos
                    institucionales desde una plataforma
                    centralizada.
                </p>

            </div>

        </div>

    </div>

</div>

@endsection

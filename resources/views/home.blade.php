@extends('layouts.app')

@section('title', 'Inicio · Préstamos UTN')

@section('content')
    <h1 class="h3 mb-4">Inicio</h1>

    @if ($rolActual === null)
        <p>Inicia sesión para ver tus módulos.</p>
    @elseif ($rolActual === 1 || $rolActual === 2)
        {{-- selecciona las tarjetas segun el rol, con el mismo orden del proyecto i --}}
        @php
            if ($rolActual === 1) {
                $modulos = [
                    'Usuarios' => 'Consultar los usuarios',
                    'Categorías' => 'Consultar las categorías',
                    'Equipos' => 'Consultar los equipos',
                    'Reportes' => 'Consultar los reportes',
                ];
            } else {
                $modulos = [
                    'Equipos' => 'Consultar los equipos',
                    'Préstamos' => 'Consultar los préstamos',
                ];
            }
        @endphp

        <div class="row row-cols-1 row-cols-md-2 g-4">
            @foreach ($modulos as $modulo => $descripcion)
                <div class="col">
                    <section class="card h-100 shadow-sm text-center">
                        <div class="card-body d-flex flex-column p-4">
                            <h2 class="h5 card-title">{{ $modulo }}</h2>
                            <p class="card-text text-body-secondary mb-4">{{ $descripcion }}</p>

                            @if ($modulo === 'Usuarios')
                                <a class="btn btn-primary w-100 mt-auto" href="{{ route('usuarios.index') }}">Abrir</a>
                            @else
                                <button class="btn btn-secondary w-100 mt-auto" type="button" disabled>
                                    No disponible
                                </button>
                            @endif
                        </div>
                    </section>
                </div>
            @endforeach
        </div>
    @else
        <p>No tiene permisos asignados.</p>
    @endif
@endsection

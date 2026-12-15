@extends('layouts.app')

@section('title', 'Gestión de préstamos')

@section('content')

    {{-- muestra el mensaje cuando se crea un prestamo --}}
    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    {{-- muestra los errores de validacion --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- encabezado del modulo --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="mb-0">
            @can('gestionar-prestamos')
                Gestión de préstamos
            @else
                Consulta de préstamos
            @endcan
        </h2>

        {{-- permite registrar prestamos si tiene permiso --}}
        @can('gestionar-prestamos')

            <button type="button" class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#modalCrearPrestamo">

                Nuevo préstamo

            </button>

        @endcan

    </div>

    {{-- filtros de busqueda --}}
    <form method="GET" action="{{ route('prestamos.index') }}"
        class="row g-2 mb-4">

        <div class="col-12 col-md-10">

            <div class="input-group">

                <span class="input-group-text bg-white">
                    <i class="bi bi-search"></i>
                </span>

                <input type="search" class="form-control"
                    id="buscar" name="buscar"
                    value="{{ $buscar ?? '' }}"
                    maxlength="150"
                    aria-label="Buscar préstamo"
                    placeholder="Buscar por usuario, operador, estado o equipo...">

            </div>

        </div>

        <div class="col-12 col-md-2">

            <button type="submit"
                class="btn btn-primary w-100">

                Buscar

            </button>

        </div>

    </form>

    {{-- tabla de prestamos --}}
    <div class="card shadow-sm mb-4">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Usuario</th>
                        <th scope="col">Operador</th>
                        <th scope="col">Estado</th>
                        <th scope="col">Fecha de inicio</th>
                        <th scope="col">Fecha de fin</th>
                        <th scope="col" class="text-center">Acciones</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($prestamos ?? [] as $prestamo)

                        <tr>

                            <td>{{ $prestamo->id }}</td>

                            <td>{{ $prestamo->nombre_usuario }}</td>

                            <td>{{ $prestamo->nombre_operador }}</td>

                            <td>{{ $prestamo->estado }}</td>

                            <td>{{ $prestamo->fecha_inicio }}</td>

                            <td>{{ $prestamo->fecha_fin }}</td>

                            <td>

                                <div class="d-flex justify-content-center gap-2">

                                    {{-- abre el detalle del prestamo seleccionado --}}
                                    <a href="{{ route('prestamos.detalle', ['id' => $prestamo->id]) }}"
                                        class="btn btn-sm text-primary"
                                        title="Consultar préstamo"
                                        aria-label="Consultar préstamo">

                                        <i class="bi bi-eye fs-5"></i>

                                    </a>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">

                                @if (!empty($buscar))
                                    No se encontraron préstamos que coincidan con la búsqueda.
                                @else
                                    No hay préstamos para mostrar.
                                @endif

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    {{-- modal para registrar prestamos --}}
    @can('gestionar-prestamos')

        @include('prestamos.Prcrear')

    @endcan

@endsection

@section('scripts')

    @can('gestionar-prestamos')

        @if ($equipoSeleccionado && $fechaSeleccionada)

            <script>
                // abre el modal cuando se llega desde el calendario
                const modalCrearPrestamo = new bootstrap.Modal(
                    document.getElementById('modalCrearPrestamo')
                );

                modalCrearPrestamo.show();
            </script>

        @endif

    @endcan

@endsection
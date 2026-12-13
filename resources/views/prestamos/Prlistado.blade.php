@extends('layouts.app')

@section('title', 'Gestión de préstamos')

@section('content')

    {{-- encabezado del modulo --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="mb-0">Gestión de préstamos</h2>

        {{-- se conectara al modal de registro --}}
        <button type="button"
                class="btn btn-primary"
                disabled>
            Nuevo préstamo
        </button>

    </div>

    {{-- filtros de busqueda --}}
    <div class="row g-2 mb-4">

        <div class="col-12 col-md-10">

            <div class="input-group">

                <span class="input-group-text bg-white">
                    <i class="bi bi-search"></i>
                </span>

                <input type="search"
                       class="form-control"
                       id="buscar"
                       name="buscar"
                       aria-label="Buscar préstamo"
                       placeholder="Buscar préstamo..."
                       disabled>

            </div>

        </div>

        <div class="col-12 col-md-2">

            <button type="button"
                    class="btn btn-primary w-100"
                    disabled>
                Buscar
            </button>

        </div>

    </div>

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

                            <td>{{ $prestamo->usuario_id }}</td>

                            <td>{{ $prestamo->operador_id }}</td>

                            <td>{{ $prestamo->estado }}</td>

                            <td>{{ $prestamo->fecha_inicio }}</td>

                            <td>{{ $prestamo->fecha_fin }}</td>

                            <td>

                                <div class="d-flex justify-content-center gap-2">

                                    {{-- se conectara al detalle del prestamo --}}
                                    <button type="button"
                                            class="btn btn-sm text-primary"
                                            title="Consultar préstamo"
                                            aria-label="Consultar préstamo"
                                            disabled>

                                        <i class="bi bi-eye fs-5"></i>

                                    </button>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No hay préstamos para mostrar.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

@endsection
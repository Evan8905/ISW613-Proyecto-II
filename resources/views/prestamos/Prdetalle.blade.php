@extends('layouts.app')

@section('title', 'Detalle del préstamo')

@section('content')

    {{-- encabezado del detalle --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="mb-0">Detalle del préstamo</h2>

        <a href="{{ route('prestamos.index') }}" class="btn btn-secondary">
            Volver
        </a>

    </div>

    {{-- datos generales del prestamo --}}
    <div class="card shadow-sm mb-4">

        <div class="card-body">

            <h3 class="h5 mb-3">Datos del préstamo</h3>

            <p>
                <strong>ID:</strong>
                {{ $prestamo->id }}
            </p>

            <p>
                <strong>Profesor:</strong>
                {{ $prestamo->nombre_usuario }}
            </p>

            <p>
                <strong>Operador:</strong>
                {{ $prestamo->nombre_operador }}
            </p>

            <p>
                <strong>Estado:</strong>
                {{ $prestamo->estado }}
            </p>

            <p>
                <strong>Fecha de inicio:</strong>
                {{ $prestamo->fecha_inicio }}
            </p>

            <p>
                <strong>Fecha de fin:</strong>
                {{ $prestamo->fecha_fin }}
            </p>

        </div>

    </div>

    {{-- opciones para cambiar el estado del prestamo --}}
    @if ($prestamo->estado === 'solicitado' || $prestamo->estado === 'aprobado')

        <div class="card shadow-sm mb-4">

            <div class="card-body">

                <h3 class="h5 mb-3">Cambiar estado</h3>

                <label for="estado" class="form-label">
                    Nuevo estado
                </label>

                <select id="estado" name="estado" class="form-select mb-3">

                    <option value="">Seleccione un estado</option>

                    @if ($prestamo->estado === 'solicitado')
                        <option value="aprobado">Aprobado</option>
                        <option value="cancelado">Cancelado</option>
                    @endif

                    @if ($prestamo->estado === 'aprobado')
                        <option value="entregado">Entregado</option>
                        <option value="cancelado">Cancelado</option>
                    @endif

                </select>

                {{-- se habilitara cuando conectemos el controlador --}}
                <button type="button" class="btn btn-primary" disabled>
                    Guardar estado
                </button>

            </div>

        </div>

    @endif

    {{-- equipos incluidos en el prestamo --}}
    <div class="card shadow-sm">

        <div class="card-body">

            <h3 class="h5 mb-3">Equipos del préstamo</h3>

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">

                        <tr>
                            <th scope="col">Código</th>
                            <th scope="col">Equipo</th>
                            <th scope="col">Fecha de devolución</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($detalles as $detalle)

                            <tr>
                                <td>{{ $detalle->codigo }}</td>
                                <td>{{ $detalle->nombre }}</td>
                                <td>
                                    {{ $detalle->fecha_devolucion ?? 'Pendiente' }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="3" class="text-center text-muted">
                                    No hay equipos asociados a este préstamo.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

@endsection
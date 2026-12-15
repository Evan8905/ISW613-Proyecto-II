@extends('layouts.app')

@section('title', 'Detalle del préstamo')

@section('content')

    {{-- muestra el resultado del cambio --}}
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

    {{-- opciones disponibles para usuarios con permiso de gestion --}}
    @can('gestionar-prestamos')

        {{-- opciones para cambiar el estado del prestamo --}}
        @if ($prestamo->estado === 'solicitado' || $prestamo->estado === 'aprobado')

            <div class="card shadow-sm mb-4">

                <div class="card-body">

                    <h3 class="h5 mb-3">Cambiar estado</h3>

                    {{-- envia el nuevo estado al controlador --}}
                    <form method="post"
                        action="{{ route('prestamos.cambiarEstado', ['id' => $prestamo->id]) }}">

                        @csrf

                        <label for="estado" class="form-label">
                            Nuevo estado
                        </label>

                        <select id="estado" name="estado" class="form-select mb-3" required>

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

                        <button type="submit" class="btn btn-primary">
                            Guardar estado
                        </button>

                    </form>

                </div>

            </div>

        @endif

        {{-- formulario para prorrogar un prestamo entregado --}}
        @if ($prestamo->estado === 'entregado' && isset($prestamo->prorrogas) && (int) $prestamo->prorrogas === 0)

            <div class="card shadow-sm mb-4">

                <div class="card-body">

                    <h3 class="h5 mb-3">Prorrogar préstamo</h3>

                    <form method="post"
                        action="{{ route('prestamos.prorrogar', ['id' => $prestamo->id]) }}">

                        @csrf

                        <div class="mb-3">

                            <label for="nueva_fecha_fin" class="form-label">
                                Nueva fecha de finalización
                            </label>

                            <input type="datetime-local"
                                id="nueva_fecha_fin"
                                name="nueva_fecha_fin"
                                class="form-control"
                                value="{{ old('nueva_fecha_fin') }}"
                                required>

                        </div>

                        <button type="submit" class="btn btn-primary">
                            Registrar prórroga
                        </button>

                    </form>

                </div>

            </div>

        @elseif ($prestamo->estado === 'entregado' && isset($prestamo->prorrogas) && (int) $prestamo->prorrogas > 0)

            <p>Este préstamo ya utilizó su prórroga.</p>

        @endif

    @endcan

    {{-- determina si el usuario puede registrar devoluciones --}}
    @php
        $puedeDevolver = Auth::user()->can('gestionar-prestamos')
            && $prestamo->estado === 'entregado';
    @endphp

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

                            @if ($puedeDevolver)
                                <th scope="col">Seleccionar</th>
                            @endif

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

                                @if ($puedeDevolver)

                                    <td>

                                        {{-- permite seleccionar un equipo pendiente --}}
                                        @if ($detalle->fecha_devolucion === null)

                                            <input type="checkbox"
                                                name="equipos[]"
                                                value="{{ $detalle->id }}"
                                                form="formDevolucion"
                                                aria-label="Devolver {{ $detalle->nombre }}">

                                        @else

                                            Devuelto

                                        @endif

                                    </td>

                                @endif

                            </tr>

                        @empty

                            <tr>

                                <td colspan="{{ $puedeDevolver ? 4 : 3 }}"
                                    class="text-center text-muted">

                                    No hay equipos asociados a este préstamo.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

                {{-- formulario para registrar la devolucion --}}
                @if ($puedeDevolver)

                    <form id="formDevolucion"
                        method="post"
                        action="{{ route('prestamos.devolver', ['id' => $prestamo->id]) }}"
                        class="mt-3">

                        @csrf

                        <button type="submit" class="btn btn-primary">
                            Registrar devolución
                        </button>

                    </form>

                @endif

            </div>

        </div>

    </div>

@endsection
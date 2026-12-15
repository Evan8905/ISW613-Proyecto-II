@php
    $ruta = $ruta ?? 'reportes.reservas-usuario';
    $mostrarUsuarios = $mostrarUsuarios ?? true;
@endphp

{{-- filtros del reporte --}}
<form method="get" action="{{ route($ruta) }}" class="row g-3 mb-4 d-print-none">

    <div class="col-12 col-md-3">

        <label for="fecha_inicio" class="form-label">
            Fecha inicial
        </label>

        <input type="date"
            id="fecha_inicio"
            name="fecha_inicio"
            class="form-control"
            value="{{ $fechaInicio }}">

    </div>

    <div class="col-12 col-md-3">

        <label for="fecha_fin" class="form-label">
            Fecha final
        </label>

        <input type="date"
            id="fecha_fin"
            name="fecha_fin"
            class="form-control"
            value="{{ $fechaFin }}">

    </div>

    {{-- muestra el filtro de usuarios cuando corresponde --}}
    @if ($mostrarUsuarios)

        <div class="col-12 col-md-4">

            <label for="usuario_id" class="form-label">
                Usuario
            </label>

            <select id="usuario_id" name="usuario_id" class="form-select">

                <option value="">Todos los usuarios</option>

                @foreach ($usuarios as $usuario)

                    <option value="{{ $usuario->id }}"
                        @selected((string) $usuarioId === (string) $usuario->id)>

                        {{ $usuario->nombre }} ({{ $usuario->correo }})

                    </option>

                @endforeach

            </select>

        </div>

    @endif

    <div class="col-12 col-md-2 d-flex align-items-end">

        <button type="submit" class="btn btn-primary w-100">
            Consultar
        </button>

    </div>

</form>
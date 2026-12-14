@php
    $prefijo = $prefijo ?? 'crear';
    $datos = $datos ?? null;
@endphp

{{-- profesor que recibe el prestamo --}}
<div class="mb-3">
    <label for="{{ $prefijo }}_usuario_id" class="form-label">
        Profesor <span class="text-danger">*</span>
    </label>

    <select class="form-select" id="{{ $prefijo }}_usuario_id" name="usuario_id" required>

        <option value="">Seleccione un profesor</option>

        @foreach ($profesores ?? [] as  $profesor)
            <option value="{{ $profesor->id }}" @selected((string) old('usuario_id', $datos->usuario_id ?? '') === (string) $profesor->id)>
                {{ $profesor->nombre }}
            </option>
        @endforeach

    </select>
</div>

{{-- operador que registra el prestamo --}}
<div class="mb-3">
    <label for="{{ $prefijo }}_operador_id" class="form-label">
        Operador <span class="text-danger">*</span>
    </label>

    <select class="form-select" id="{{ $prefijo }}_operador_id" name="operador_id" required>

        <option value="">Seleccione un operador</option>

        @foreach ($operadores ?? [] as $operador)
            <option value="{{ $operador->id }}" @selected((string) old('operador_id', $datos->operador_id ?? '') === (string) $operador->id)>
                {{ $operador->nombre }}
            </option>
        @endforeach

    </select>
</div>

{{-- equipos incluidos en el prestamo --}}
<div class="mb-3">

    <label for="{{ $prefijo }}_equipos" class="form-label">
        Equipos <span class="text-danger">*</span>
    </label>

    <select class="form-select"
            id="{{ $prefijo }}_equipos"
            name="equipos[]"
            multiple
            required>

        @foreach ($equipos ?? [] as $equipo)
            <option value="{{ $equipo->id }}">
                {{ $equipo->codigo }} - {{ $equipo->nombre }}
            </option>
        @endforeach

    </select>

    <div class="form-text">
        Mantén presionada la tecla Ctrl para seleccionar varios equipos.
    </div>

</div>




{{-- estado del prestamo --}}
<div class="mb-3">

    <label for="{{ $prefijo }}_estado" class="form-label">
        Estado del préstamo <span class="text-danger">*</span>
    </label>

    <select class="form-select" id="{{ $prefijo }}_estado" name="estado" required>

        <option value="">Seleccione un estado</option>

        <option value="solicitado" @selected(old('estado', $datos->estado ?? '') === 'solicitado')>
            Solicitado
        </option>

        <option value="aprobado" @selected(old('estado', $datos->estado ?? '') === 'aprobado')>
            Aprobado
        </option>

        <option value="entregado" @selected(old('estado', $datos->estado ?? '') === 'entregado')>
            Entregado
        </option>

        <option value="devuelto" @selected(old('estado', $datos->estado ?? '') === 'devuelto')>
            Devuelto
        </option>

        <option value="cancelado" @selected(old('estado', $datos->estado ?? '') === 'cancelado')>
            Cancelado
        </option>

    </select>

</div>

{{-- fecha de inicio --}}
<div class="mb-3">
    <label for="{{ $prefijo }}_fecha_inicio" class="form-label">
        Fecha de inicio <span class="text-danger">*</span>
    </label>

    <input type="datetime-local" class="form-control" id="{{ $prefijo }}_fecha_inicio" name="fecha_inicio"
        value="{{ old('fecha_inicio', isset($datos->fecha_inicio) ? date('Y-m-d\TH:i', strtotime($datos->fecha_inicio)) : '') }}"
        required>
</div>

{{-- fecha de fin --}}
<div class="mb-3">
    <label for="{{ $prefijo }}_fecha_fin" class="form-label">
        Fecha de fin <span class="text-danger">*</span>
    </label>

    <input type="datetime-local" class="form-control" id="{{ $prefijo }}_fecha_fin" name="fecha_fin"
        value="{{ old('fecha_fin', isset($datos->fecha_fin) ? date('Y-m-d\TH:i', strtotime($datos->fecha_fin)) : '') }}"
        required>
</div>
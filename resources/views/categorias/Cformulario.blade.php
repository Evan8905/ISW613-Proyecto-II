@php
    $prefijo = $prefijo ?? 'crear';
    $datos = $datos ?? null;
@endphp

{{-- nombre de la categoria --}}
<div class="mb-3">
    <label for="{{ $prefijo }}_nombre" class="form-label">
        Nombre <span class="text-danger">*</span>
    </label>

    <input type="text"
           class="form-control"
           id="{{ $prefijo }}_nombre"
           name="nombre"
           value="{{ old('nombre', $datos->nombre ?? '') }}"
           maxlength="50"
           required>
</div>

{{-- dias maximos de prestamo --}}
<div class="mb-3">
    <label for="{{ $prefijo }}_dias_max_prestamo" class="form-label">
        Días máximos de préstamo <span class="text-danger">*</span>
    </label>

    <input type="number"
           class="form-control"
           id="{{ $prefijo }}_dias_max_prestamo"
           name="dias_max_prestamo"
           value="{{ old('dias_max_prestamo', $datos->dias_max_prestamo ?? '') }}"
           min="1"
           step="1"
           required>
</div>

@php
    $prefijo = $prefijo ?? 'crear';
    $datos = $datos ?? [];
@endphp

{{-- Código del equipo --}}
<div class="mb-3">
    <label for="{{ $prefijo }}_codigo" class="form-label">
        Código del equipo <span class="text-danger">*</span>
    </label>

    <input type="text"
           class="form-control"
           id="{{ $prefijo }}_codigo"
           name="codigo"
           value="{{ $datos['codigo'] ?? '' }}"
           maxlength="50"
           placeholder="Ej. EQ-005"
           required>
</div>

{{-- Nombre del equipo --}}
<div class="mb-3">
    <label for="{{ $prefijo }}_nombre" class="form-label">
        Nombre del equipo <span class="text-danger">*</span>
    </label>

    <input type="text"
           class="form-control"
           id="{{ $prefijo }}_nombre"
           name="nombre"
           value="{{ $datos['nombre'] ?? '' }}"
           maxlength="150"
           placeholder="Ingrese el nombre del equipo"
           required>
</div>

{{-- Categoría --}}
<div class="mb-3">
    <label for="{{ $prefijo }}_categoria_id" class="form-label">
        Categoría <span class="text-danger">*</span>
    </label>

    <select class="form-select"
            id="{{ $prefijo }}_categoria_id"
            name="categoria_id"
            required>

        <option value="">Seleccione una categoría</option>
        {{-- Cargar las categorías disponibles desde la base de datos --}}
        @foreach ($categorias as $categoria)
            <option value="{{ $categoria->id }}">
                {{ $categoria->nombre }}
            </option>
        @endforeach

    </select>
</div>

{{-- Estado --}}
<div class="mb-3">
    <label for="{{ $prefijo }}_estado" class="form-label">
        Estado <span class="text-danger">*</span>
    </label>

    <select class="form-select"
            id="{{ $prefijo }}_estado"
            name="estado"
            required>

        <option value="Disponible">Disponible</option>
        <option value="Prestado">Prestado</option>
        <option value="Mantenimiento">Mantenimiento</option>

    </select>
</div>

{{-- Imágenes --}}
<div class="mb-3">
    <label for="{{ $prefijo }}_imagenes" class="form-label">
        Imágenes del equipo
    </label>

    <input type="file"
           class="form-control"
           id="{{ $prefijo }}_imagenes"
           name="imagenes[]"
           accept="image/*"
           multiple>

    <div class="form-text">
        Puede seleccionar múltiples imágenes del equipo.
    </div>
</div>

@php
    $prefijo = $prefijo ?? 'crear';
    $datos = $datos ?? null;
@endphp

{{-- nombre del proveedor --}}
<div class="mb-3">

    <label for="{{ $prefijo }}_nombre" class="form-label">
        Nombre <span class="text-danger">*</span>
    </label>

    <input type="text"
           class="form-control"
           id="{{ $prefijo }}_nombre"
           name="nombre"
           value="{{ old('nombre', $datos->nombre ?? '') }}"
           maxlength="150"
           placeholder="Ingrese el nombre del proveedor"
           required>

    @error('nombre')
        <p class="text-danger mb-0">{{ $message }}</p>
    @enderror

</div>

{{-- contacto del proveedor --}}
<div class="mb-3">

    <label for="{{ $prefijo }}_contacto" class="form-label">
        Contacto <span class="text-danger">*</span>
    </label>

    <input type="text"
           class="form-control"
           id="{{ $prefijo }}_contacto"
           name="contacto"
           value="{{ old('contacto', $datos->contacto ?? '') }}"
           maxlength="255"
           placeholder="Ingrese la información de contacto"
           required>

    @error('contacto')
        <p class="text-danger mb-0">{{ $message }}</p>
    @enderror

</div>

{{-- informacion general del proveedor --}}
<div class="mb-3">

    <label for="{{ $prefijo }}_informacion_general" class="form-label">
        Información general
    </label>

    <textarea class="form-control"
              id="{{ $prefijo }}_informacion_general"
              name="informacion_general"
              rows="3"
              placeholder="Ingrese información adicional">{{ old('informacion_general', $datos->informacion_general ?? '') }}</textarea>

    @error('informacion_general')
        <p class="text-danger mb-0">{{ $message }}</p>
    @enderror

</div>
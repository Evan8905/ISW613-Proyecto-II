@php
    $prefijo = $prefijo ?? 'crear';
    $datos = $datos ?? null;
@endphp

{{-- nombre del usuario --}}
<div class="mb-3">
    <label for="{{ $prefijo }}_nombre" class="form-label">
        Nombre <span class="text-danger">*</span>
    </label>

    <input type="text"
           class="form-control"
           id="{{ $prefijo }}_nombre"
           name="nombre"
           value="{{ old('nombre', $datos->nombre ?? '') }}"
           maxlength="100"
           required>
</div>

{{-- correo del usuario --}}
<div class="mb-3">
    <label for="{{ $prefijo }}_correo" class="form-label">
        Correo <span class="text-danger">*</span>
    </label>

    <input type="email"
           class="form-control"
           id="{{ $prefijo }}_correo"
           name="correo"
           value="{{ old('correo', $datos->correo ?? '') }}"
           maxlength="150"
           required>
</div>

{{-- rol del usuario --}}
<div class="mb-3">
    <label for="{{ $prefijo }}_rol_id" class="form-label">
        Rol <span class="text-danger">*</span>
    </label>

    <select class="form-select"
            id="{{ $prefijo }}_rol_id"
            name="rol_id"
            required>

        <option value="">Seleccione un rol</option>

        @foreach ($roles as $id => $nombre)
            <option value="{{ $id }}"
                @selected((string) old('rol_id', $datos->rol_id ?? '') === (string) $id)>
                {{ $nombre }}
            </option>
        @endforeach

    </select>
</div>

{{-- al crear se solicita la contraseña --}}
@if ($prefijo === 'crear')
    <div class="mb-3">
        <label for="{{ $prefijo }}_password" class="form-label">
            Contraseña <span class="text-danger">*</span>
        </label>

        <input type="password"
               class="form-control"
               id="{{ $prefijo }}_password"
               name="password"
               minlength="8"
               maxlength="72"
               autocomplete="new-password"
               required>
    </div>

    <div class="mb-3">
        <label for="{{ $prefijo }}_password_confirmation" class="form-label">
            Confirmar contraseña <span class="text-danger">*</span>
        </label>

        <input type="password"
               class="form-control"
               id="{{ $prefijo }}_password_confirmation"
               name="password_confirmation"
               autocomplete="new-password"
               required>
    </div>
@endif

{{-- al editar se permite cambiar el estado --}}
@if ($prefijo === 'editar')
    <div class="mb-3">
        <label for="{{ $prefijo }}_estado" class="form-label">
            Estado <span class="text-danger">*</span>
        </label>

        <select class="form-select"
                id="{{ $prefijo }}_estado"
                name="estado"
                required>

            <option value="1"
                @selected((string) old('estado', $datos->estado ?? '') === '1')>
                Activo
            </option>

            <option value="0"
                @selected((string) old('estado', $datos->estado ?? '') === '0')>
                Inactivo
            </option>

        </select>
    </div>
@endif
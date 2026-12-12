
{{-- Código del equipo --}}
<div class="mb-3">

    <label for="codigo" class="form-label">
        Código del equipo <span class="text-danger">*</span>
    </label>

    <input type="text"
           class="form-control"
           id="codigo"
           name="codigo"
           maxlength="50"
           placeholder="Ej. EQ-005"
           required>

</div>

{{-- Nombre del equipo --}}
<div class="mb-3">

    <label for="nombre" class="form-label">
        Nombre del equipo <span class="text-danger">*</span>
    </label>

    <input type="text"
           class="form-control"
           id="nombre"
           name="nombre"
           maxlength="150"
           placeholder="Ingrese el nombre del equipo"
           required>

</div>

{{-- Categoría --}}
<div class="mb-3">

    <label for="categoria_id" class="form-label">
        Categoría <span class="text-danger">*</span>
    </label>

    <select class="form-select"
            id="categoria_id"
            name="categoria_id"
            required>

        <option value="">Seleccione una categoría</option>
        <option value="1">Computación</option>
        <option value="2">Audiovisual</option>
        <option value="3">Impresión</option>

    </select>

</div>

{{-- Estado --}}
<div class="mb-3">

    <label for="estado" class="form-label">
        Estado <span class="text-danger">*</span>
    </label>

    <select class="form-select"
            id="estado"
            name="estado"
            required>

        <option value="Disponible">Disponible</option>
        <option value="Mantenimiento">Mantenimiento</option>

    </select>

</div>

{{-- Imágenes del equipo --}}
<div class="mb-3">

    <label for="imagenes" class="form-label">
        Imágenes del equipo
    </label>

    <input type="file"
           class="form-control"
           id="imagenes"
           name="imagenes[]"
           accept="image/*"
           multiple>

    <div class="form-text">
        Puede seleccionar múltiples imágenes del equipo.
    </div>

</div>


{{-- Modal de edición de equipos --}}
<div class="modal fade"
     id="modalEditarEquipo"
     tabindex="-1"
     aria-labelledby="modalEditarEquipoLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">

        <div class="modal-content">

            {{-- Encabezado --}}
            <div class="modal-header">

                <h5 class="modal-title" id="modalEditarEquipoLabel">
                    Editar equipo
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Cerrar">
                </button>

            </div>

            {{-- Formulario para actualizar un equipo existente --}}
            <form id="formEditarEquipo"
                method="POST"
                enctype="multipart/form-data"
                class="d-flex flex-column overflow-hidden">

                {{-- Protege el formulario contra solicitudes falsificadas (CSRF). --}}
                @csrf

                {{-- Indica a Laravel que la solicitud es de actualización. --}}
                @method('PUT')

                {{-- Versión del equipo para controlar la concurrencia. --}}
                <input type="hidden" name="version" id="editar_version">

                {{-- Contenido --}}
                <div class="modal-body">

                    @include('equipos.formulario', [
                        'prefijo' => 'editar'
                    ])

                    {{-- Imágenes actuales --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Imágenes actuales
                        </label>

                        {{-- Contenedor dinámico de imágenes --}}
                        <div id="editar_imagenes_actuales"
                            class="row g-3">
                        </div>

                        {{-- Mensaje cuando no existen imágenes --}}
                        <div id="editar_sin_imagenes"
                            class="border rounded p-3 text-center">

                            <i class="bi bi-images fs-2 text-secondary"></i>

                            <p class="text-muted mb-0">
                                No hay imágenes registradas.
                            </p>

                        </div>

                    </div>
                </div>

                {{-- Botones --}}
                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Cancelar
                    </button>

                    <button type="submit"
                            class="btn btn-primary">

                        <i class="bi bi-floppy me-1"></i>
                        Guardar cambios

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

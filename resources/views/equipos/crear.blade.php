
{{-- Modal de registro de equipos --}}
<div class="modal fade"
     id="modalCrearEquipo"
     tabindex="-1"
     aria-labelledby="modalCrearEquipoLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-lg">

        <div class="modal-content">

            {{-- Encabezado del modal --}}
            <div class="modal-header">

                <h5 class="modal-title" id="modalCrearEquipoLabel">
                    Registrar equipo
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Cerrar">
                </button>

            </div>

            {{-- Formulario para registrar un nuevo equipo --}}
            <form action="{{ route('equipos.store') }}"
                method="POST"
                enctype="multipart/form-data">
                
                {{-- Protege el formulario contra solicitudes falsificadas (CSRF). --}}
                @csrf

                {{-- Contenido del modal --}}
                <div class="modal-body">

                    @include('equipos.formulario')

                </div>

                {{-- Botones del modal --}}
                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Cancelar
                    </button>

                    <button type="submit"
                            class="btn btn-primary">
                        <i class="bi bi-floppy me-1"></i>
                        Guardar equipo
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<div class="modal fade"
     id="modalEliminarEquipo"
     tabindex="-1"
     aria-labelledby="tituloEliminarEquipo"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="tituloEliminarEquipo">
                    Eliminar equipo
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Cerrar">
                </button>
            </div>

            {{-- Formulario para eliminar lógicamente un equipo --}}
            <form id="formEliminarEquipo" method="POST">

                {{-- Protege el formulario contra solicitudes falsificadas (CSRF). --}}
                @csrf

                {{-- Indica a Laravel que la solicitud es de eliminación. --}}
                @method('DELETE')

                <div class="modal-body">
                    ¿Está seguro de que desea eliminar este equipo?
                </div>
                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        No
                    </button>

                    <button type="submit"
                            class="btn btn-danger">
                        Sí
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
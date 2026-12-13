{{-- modal de edicion de prestamos --}}
<div class="modal fade"
     id="modalEditarPrestamo"
     tabindex="-1"
     aria-labelledby="modalEditarPrestamoLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">

        <div class="modal-content">

            {{-- encabezado del modal --}}
            <div class="modal-header">

                <h5 class="modal-title" id="modalEditarPrestamoLabel">
                    Editar préstamo
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Cerrar">
                </button>

            </div>

            <form>

                {{-- contenido del modal --}}
                <div class="modal-body">

                    {{-- aqui incluiremos el formulario de prestamos --}}

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Cancelar
                    </button>

                    <button type="button"
                            class="btn btn-primary"
                            disabled>
                        <i class="bi bi-floppy me-1"></i>
                        Guardar cambios
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>
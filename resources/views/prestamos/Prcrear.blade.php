{{-- modal de registro de prestamos --}}
<div class="modal fade"
     id="modalCrearPrestamo"
     tabindex="-1"
     aria-labelledby="modalCrearPrestamoLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-lg">

        <div class="modal-content">

            {{-- encabezado del modal --}}
            <div class="modal-header">

                <h5 class="modal-title" id="modalCrearPrestamoLabel">
                    Registrar préstamo
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Cerrar">
                </button>

            </div>

            <form>

                {{-- campos del prestamo --}}
                <div class="modal-body">

                    @include('prestamos.Prformulario', [
                        'prefijo' => 'crear',
                        'datos' => null
                    ])

                </div>

                {{-- botones del modal --}}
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
                        Guardar préstamo

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>
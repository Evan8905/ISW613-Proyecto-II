{{-- modal para confirmar la eliminacion --}}
<div class="modal fade"
     id="modalEliminarPrestamo"
     tabindex="-1"
     aria-labelledby="tituloEliminarPrestamo"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title" id="tituloEliminarPrestamo">
                    Eliminar préstamo
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Cerrar">
                </button>

            </div>

            <form>

                <div class="modal-body">
                    ¿Está seguro de que desea eliminar este préstamo?
                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        No
                    </button>

                    <button type="button"
                            class="btn btn-danger"
                            disabled>
                        Sí, eliminar
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>
{{-- modal para confirmar la desactivacion --}}
<div class="modal fade"
     id="modalEliminarCategoria"
     tabindex="-1"
     aria-labelledby="tituloEliminarCategoria"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title" id="tituloEliminarCategoria">
                    Desactivar categoría
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Cerrar">
                </button>

            </div>

            {{-- envia la desactivacion al controlador --}}
            <form method="post" action="{{ route('categorias.procesar') }}">

                @csrf

                <input type="hidden" name="accion" value="eliminar">
                <input type="hidden" name="id" id="eliminar_categoria_id">

                <div class="modal-body">
                    ¿Está seguro de que desea desactivar esta categoría?
                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        No
                    </button>

                    <button type="submit"
                            class="btn btn-danger">
                        Sí, desactivar
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>
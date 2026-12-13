{{-- modal de registro de categorias --}}
<div class="modal fade"
     id="modalCrearCategoria"
     tabindex="-1"
     aria-labelledby="modalCrearCategoriaLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="modalCrearCategoriaLabel">
                    Registrar categoría
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Cerrar"></button>
            </div>

            <form method="post" action="{{ route('categorias.procesar') }}">
                @csrf

                <input type="hidden" name="accion" value="crear">

                <div class="modal-body">
                    @include('categorias.Cformulario', [
                        'prefijo' => 'crear',
                        'datos' => null
                    ])
                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Cancelar
                    </button>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-floppy me-1"></i>
                        Guardar categoría
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
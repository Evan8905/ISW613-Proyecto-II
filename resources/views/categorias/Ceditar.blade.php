{{-- modal de edicion de categorias --}}
@if ($categoriaEditar)
    <div class="modal fade"
         id="modalEditarCategoria"
         tabindex="-1"
         aria-labelledby="modalEditarCategoriaLabel"
         aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">

            <div class="modal-content">

                {{-- encabezado del modal --}}
                <div class="modal-header">

                    <h5 class="modal-title" id="modalEditarCategoriaLabel">
                        Editar categoría
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Cerrar">
                    </button>

                </div>

                {{-- envia los cambios al controlador --}}
                <form method="post" action="{{ route('categorias.procesar') }}">

                    @csrf

                    <input type="hidden" name="accion" value="actualizar">
                    <input type="hidden" name="id" value="{{ $categoriaEditar->id }}">

                    <div class="modal-body">

                        @include('categorias.Cformulario', [
                            'prefijo' => 'editar',
                            'datos' => $categoriaEditar
                        ])

                    </div>

                    <div class="modal-footer">

                        <a href="{{ route('categorias.index') }}"
                           class="btn btn-secondary">
                            Cancelar
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-floppy me-1"></i>
                            Guardar cambios
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>
@endif
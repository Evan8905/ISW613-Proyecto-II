{{-- modal de edicion de usuarios --}}
@if ($editing)
    <div class="modal fade"
         id="modalEditarUsuario"
         tabindex="-1"
         aria-labelledby="modalEditarUsuarioLabel"
         aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">

            <div class="modal-content">

                {{-- encabezado del modal --}}
                <div class="modal-header">

                    <h5 class="modal-title" id="modalEditarUsuarioLabel">
                        Editar usuario
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Cerrar">
                    </button>

                </div>

                {{-- envia los cambios al controlador --}}
                <form method="post" action="{{ route('usuarios.procesar') }}">

                    @csrf

                    <input type="hidden" name="accion" value="actualizar">
                    <input type="hidden" name="id" value="{{ $editing->id }}">

                    <div class="modal-body">

                        @include('usuarios.Uformulario', [
                            'prefijo' => 'editar',
                            'datos' => $editing
                        ])

                    </div>

                    <div class="modal-footer">

                        <a href="{{ route('usuarios.index') }}"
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
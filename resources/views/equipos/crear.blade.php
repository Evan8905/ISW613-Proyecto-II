{{-- modal de registro de usuarios --}}
<div class="modal fade"
     id="modalCrearUsuario"
     tabindex="-1"
     aria-labelledby="modalCrearUsuarioLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-lg">

        <div class="modal-content">

            {{-- encabezado del modal --}}
            <div class="modal-header">

                <h5 class="modal-title" id="modalCrearUsuarioLabel">
                    Registrar usuario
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

                    @include('usuarios.Uformulario')

                </div>

                {{-- botones del modal --}}
                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Cancelar
                    </button>

                    <button type="button"
                            class="btn btn-primary">
                        <i class="bi bi-floppy me-1"></i>
                        Guardar usuario
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>
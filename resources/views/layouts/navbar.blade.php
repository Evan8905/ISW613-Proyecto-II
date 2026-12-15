<nav class="navbar navbar-expand-lg navbar-dark bg-primary" aria-label="Navegación principal">

    <div class="container-fluid">

        <a class="navbar-brand" href="{{ route('dashboard') }}">
            SIGEL
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPrincipal"
            aria-controls="navbarPrincipal" aria-expanded="false" aria-label="Abrir menú">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarPrincipal">

            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-3">

                {{-- Gestión de usuarios --}}
                @can('gestionar-usuarios')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('usuarios.*') ? 'active' : '' }}"
                            href="{{ route('usuarios.index') }}">
                            Usuarios
                        </a>
                    </li>
                @endcan

                {{-- Gestión de proveedores --}}
                @can('gestionar-proveedores')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('proveedores.*') ? 'active' : '' }}"
                            href="{{ route('proveedores.index') }}">
                            Proveedores
                        </a>
                    </li>
                @endcan

                {{-- Gestión de categorías --}}
                @can('gestionar-categorias')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('categorias.*') ? 'active' : '' }}"
                            href="{{ route('categorias.index') }}">
                            Categorías
                        </a>
                    </li>
                @endcan

                {{-- Consulta de equipos --}}
                @can('consultar-equipos')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('equipos.*') ? 'active' : '' }}"
                            href="{{ route('equipos.index') }}">
                            Equipos
                        </a>
                    </li>
                @endcan

                {{-- Consulta de préstamos --}}
                @can('consultar-prestamos')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('prestamos.*') ? 'active' : '' }}"
                            href="{{ route('prestamos.index') }}">
                            Préstamos
                        </a>
                    </li>
                @endcan

                {{-- Consulta del calendario --}}
                @can('consultar-calendario')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('calendario.*') ? 'active' : '' }}"
                            href="{{ route('calendario.index') }}">
                            Calendario
                        </a>
                    </li>
                @endcan

                {{-- Consulta de reportes --}}
                @can('consultar-reportes')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('reportes.*') ? 'active' : '' }}"
                            href="{{ route('reportes.reservas-usuario') }}">
                            Reportes
                        </a>
                    </li>
                @endcan

            </ul>

            @auth

                <span class="navbar-text text-white me-3">
                    {{ Auth::user()->nombre }}
                </span>

                <form method="POST" action="{{ route('logout') }}">

                    @csrf

                    <button type="submit" class="btn btn-outline-light">
                        Cerrar sesión
                    </button>

                </form>

            @endauth

        </div>

    </div>

</nav>
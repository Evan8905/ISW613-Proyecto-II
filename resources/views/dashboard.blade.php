@extends('layouts.app')

@section('title', 'Dashboard | SIGEL')

@section('styles')

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background-color: #f5f7fa;
        }

        .welcome-panel {
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 35px;
        }

        .welcome-label {
            color: #0d6efd;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .quick-access-card {
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 25px;
            height: 100%;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .quick-access-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
        }

        .module-icon {
            width: 55px;
            height: 55px;
            background-color: #eaf2ff;
            color: #0d6efd;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            margin-bottom: 20px;
        }

        .module-title {
            font-size: 19px;
            font-weight: 600;
            color: #212529;
        }

        .module-description {
            color: #6c757d;
            font-size: 14px;
            min-height: 45px;
        }

        .module-link {
            color: #0d6efd;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
        }

        .module-link:hover {
            color: #084298;
        }
    </style>

@endsection

@section('content')

    <main class="container py-5">

        {{-- Panel de bienvenida --}}
        <section class="welcome-panel mb-5">

            <p class="welcome-label mb-3">
                SISTEMA DE GESTIÓN DE EQUIPOS Y PRÉSTAMOS
            </p>

            <h1 class="fw-bold mb-3">
                ¡Bienvenido, {{ Auth::user()->nombre }}!
            </h1>

            <h5 class="text-secondary mb-2">
                ¿Qué deseas hacer hoy?
            </h5>

            <p class="text-muted mb-0">
                Selecciona una de las opciones para comenzar a trabajar.
            </p>

        </section>

        {{-- Muestra la paginación cuando se recibe la página actual y el total --}}
        @if (isset($pagina, $totalPaginas))

            <nav class="d-flex align-items-center gap-3 mb-4" aria-label="Páginas de categorías">

                {{-- Conserva el filtro al retroceder --}}
                @if ($pagina > 1)
                    <a href="{{ url()->query(url()->current(), [
                        'pagina' => $pagina - 1,
                        'filtro' => $filtro ?? '',
                    ]) }}" class="btn btn-outline-primary">
                        Anterior
                    </a>
                @endif

                <span>
                    Página {{ $pagina }} de {{ $totalPaginas }}
                </span>

                {{-- Conserva el filtro al avanzar --}}
                @if ($pagina < $totalPaginas)
                    <a href="{{ url()->query(url()->current(), [
                        'pagina' => $pagina + 1,
                        'filtro' => $filtro ?? '',
                    ]) }}" class="btn btn-outline-primary">
                        Siguiente
                    </a>
                @endif

            </nav>

        @endif

        {{-- Accesos rápidos --}}
        <section>

            <h4 class="fw-bold mb-4">Accesos rápidos</h4>

            <div class="row g-4">

                {{-- Gestión de usuarios --}}
                @can('gestionar-usuarios')

                    <div class="col-12 col-md-6 col-lg-4">

                        <div class="quick-access-card">

                            <div class="module-icon">
                                <i class="bi bi-people"></i>
                            </div>

                            <h2 class="module-title">Usuarios</h2>

                            <p class="module-description">
                                Administra los usuarios del sistema.
                            </p>

                            <a href="{{ route('usuarios.index') }}" class="module-link">
                                Acceder
                                <i class="bi bi-arrow-right ms-1"></i>
                            </a>

                        </div>

                    </div>

                @endcan

                {{-- Gestión de proveedores --}}
                @can('gestionar-proveedores')

                    <div class="col-12 col-md-6 col-lg-4">

                        <div class="quick-access-card">

                            <div class="module-icon">
                                <i class="bi bi-truck"></i>
                            </div>

                            <h2 class="module-title">Proveedores</h2>

                            <p class="module-description">
                                Consulta y administra los proveedores.
                            </p>

                            <a href="{{ route('proveedores.index') }}" class="module-link">
                                Acceder
                                <i class="bi bi-arrow-right ms-1"></i>
                            </a>

                        </div>

                    </div>

                @endcan

                {{-- Gestión de categorías --}}
                @can('gestionar-categorias')

                    <div class="col-12 col-md-6 col-lg-4">

                        <div class="quick-access-card">

                            <div class="module-icon">
                                <i class="bi bi-folder"></i>
                            </div>

                            <h2 class="module-title">Categorías</h2>

                            <p class="module-description">
                                Organiza las categorías de equipos.
                            </p>

                            <a href="{{ route('categorias.index') }}" class="module-link">
                                Acceder
                                <i class="bi bi-arrow-right ms-1"></i>
                            </a>

                        </div>

                    </div>

                @endcan

                {{-- Consulta y gestión de equipos --}}
                @can('consultar-equipos')

                    <div class="col-12 col-md-6 col-lg-4">

                        <div class="quick-access-card">

                            <div class="module-icon">
                                <i class="bi bi-pc-display"></i>
                            </div>

                            <h2 class="module-title">Equipos</h2>

                            <p class="module-description">

                                @can('gestionar-equipos')
                                    Consulta y administra los equipos.
                                @else
                                    Consulta los equipos registrados.
                                @endcan

                            </p>

                            <a href="{{ route('equipos.index') }}" class="module-link">
                                Acceder
                                <i class="bi bi-arrow-right ms-1"></i>
                            </a>

                        </div>

                    </div>

                @endcan

                {{-- Nuevo préstamo --}}
                @can('gestionar-prestamos')

                    <div class="col-12 col-md-6 col-lg-4">

                        <div class="quick-access-card">

                            <div class="module-icon">
                                <i class="bi bi-clipboard-plus"></i>
                            </div>

                            <h2 class="module-title">Nuevo préstamo</h2>

                            <p class="module-description">
                                Registra un nuevo préstamo de equipos.
                            </p>

                            <span class="text-muted small">
                                Próximamente
                            </span>

                        </div>

                    </div>

                @endcan

                {{-- Consulta y gestión de préstamos --}}
                @can('consultar-prestamos')

                    <div class="col-12 col-md-6 col-lg-4">

                        <div class="quick-access-card">

                            <div class="module-icon">
                                <i class="bi bi-clipboard-check"></i>
                            </div>

                            <h2 class="module-title">Préstamos</h2>

                            <p class="module-description">

                                @can('gestionar-prestamos')
                                    Consulta y gestiona los préstamos registrados.
                                @else
                                    Consulta los préstamos registrados.
                                @endcan

                            </p>

                            <a href="{{ route('prestamos.index') }}" class="module-link">
                                Acceder
                                <i class="bi bi-arrow-right ms-1"></i>
                            </a>

                        </div>

                    </div>

                @endcan

                {{-- Consulta del calendario --}}
                @can('consultar-calendario')

                    <div class="col-12 col-md-6 col-lg-4">

                        <div class="quick-access-card">

                            <div class="module-icon">
                                <i class="bi bi-calendar-week"></i>
                            </div>

                            <h2 class="module-title">Calendario</h2>

                            <p class="module-description">
                                Consulta la disponibilidad de los equipos.
                            </p>

                            <a href="{{ route('calendario.index') }}" class="module-link">
                                Acceder
                                <i class="bi bi-arrow-right ms-1"></i>
                            </a>

                        </div>

                    </div>

                @endcan

                {{-- Consulta de reportes --}}
                @can('consultar-reportes')

                    <div class="col-12 col-md-6 col-lg-4">

                        <div class="quick-access-card">

                            <div class="module-icon">
                                <i class="bi bi-bar-chart"></i>
                            </div>

                            <h2 class="module-title">Reportes</h2>

                            <p class="module-description">
                                Consulta los reportes del sistema.
                            </p>

                            <a href="{{ route('reportes.reservas-usuario') }}" class="module-link">
                                Acceder
                                <i class="bi bi-arrow-right ms-1"></i>
                            </a>

                        </div>

                    </div>

                @endcan

            </div>

        </section>

    </main>

@endsection
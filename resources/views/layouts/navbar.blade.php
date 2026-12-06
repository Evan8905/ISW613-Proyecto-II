<nav class="navbar navbar-dark bg-primary" aria-label="Navegación principal">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard') }}">Préstamos UTN</a>
        <a class="nav-link text-white py-2" @if (request()->routeIs('dashboard')) aria-current="page" @endif href="{{ route('dashboard') }}">Inicio</a>
    </div>
</nav>

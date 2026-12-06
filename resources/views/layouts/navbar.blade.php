<nav class="navbar navbar-dark bg-primary" aria-label="Navegación principal">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">Préstamos UTN</a>
        <a class="nav-link text-white py-2" @if (request()->routeIs('home')) aria-current="page" @endif href="{{ route('home') }}">Inicio</a>
    </div>
</nav>

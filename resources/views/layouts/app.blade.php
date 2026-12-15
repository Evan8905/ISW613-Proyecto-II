<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'SIGEL')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

    @yield('styles')

</head>

<body class="d-flex flex-column min-vh-100">

    @auth

        <div class="d-print-none">
            @include('layouts.header')
        </div>

    @endauth

    @auth

        <main class="container flex-grow-1 py-4">
            @yield('content')
        </main>

    @else

        @yield('content')

    @endauth

    @auth

        <div class="d-print-none">
            @include('layouts.footer')
        </div>

    @endauth

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @yield('scripts')

</body>
</html>
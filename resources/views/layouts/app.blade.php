<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- cada vista define su titulo, proyecto ii es el valor por defecto --}}
    <title>@yield('title', 'Proyecto II')</title>
    {{-- bootstrap se carga una vez desde el cdn, integrity verifica el archivo descargado --}}
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX"
        crossorigin="anonymous"
    >
</head>
<body>
    <main class="container py-4">
        {{-- blade inserta aqui la seccion content de la vista hija --}}
        @yield('content')
    </main>
</body>
</html>

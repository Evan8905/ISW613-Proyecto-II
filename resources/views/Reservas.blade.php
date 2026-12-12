@extends('layouts.app')

@section('title', 'Reservas')

@section('content')
    <div class="container">
        <h1>Reservas</h1>
    </div>
@endsection

<div class="container">
    {{-- muestra el titulo de la pagina --}}
    <h1 class="h3 mb-4">Reservas</h1>

    {{-- muestra la estructura de la tabla --}}
    <div class="table-responsive bg-white border rounded shadow-sm">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Acciones</th>
                </tr>
            </thead>

            <tbody>
                {{-- aqui se mostraran las reservas cuando se conecte el controlador --}}
            </tbody>
        </table>
    </div>
</div>
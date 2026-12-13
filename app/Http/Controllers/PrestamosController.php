<?php

namespace App\Http\Controllers;

class PrestamosController extends Controller
{
     // muestra el listado de prestamos
    public function index()
    {
        return view('prestamos.Prlistado');
    }

}
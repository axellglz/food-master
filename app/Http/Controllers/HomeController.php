<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        # Se obtiene la lista de productos destacados utilizando el scope 'destacados' definido en el modelo Producto.
        # Esto permite filtrar los productos que están marcados como destacados y disponibles para mostrarlos en la vista principal.
        # with('categoria') carga la categoría de cada producto en la misma consulta (evita el problema N+1),
        # y take(3) limita el resultado a 3 productos.
        $productosDestacados = \App\Models\Producto::destacados()->with('categoria')->take(3)->get();

        # Se retorna la vista 'home' pasando la lista de productos destacados como variable.
        return view('home', compact('productosDestacados'));
    }
}

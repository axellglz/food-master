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
        # orderBy('id') es OBLIGATORIO junto con take(): sin un orden, PostgreSQL devuelve las filas en el orden
        # en que estén guardadas, y cada vez que se edita un producto lo mueve al final, así que los
        # "3 primeros" cambiaban solos. Con orderBy('id') siempre salen los mismos.
        $productosDestacados = \App\Models\Producto::destacados()
            ->with('categoria')
            ->orderBy('id')
            ->take(3)
            ->get();

        # Se retorna la vista 'home' pasando la lista de productos destacados como variable.
        return view('home', compact('productosDestacados'));
    }
}

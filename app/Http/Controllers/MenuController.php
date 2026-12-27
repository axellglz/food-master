<?php

namespace App\Http\Controllers;

use App\Models\Categoria;

# En esta clase se realiza la lógica para mostrar el menú de la aplicación
class MenuController extends Controller
{

    # Esta funcion obtiene las categorías y sus productos asociados, ordenados por posición, 
    # y los pasa a la vista 'menu' para su visualización.
    public function index()
    {
        # Se obtienen las categorías ordenadas por posición, cada una solo con sus productos disponibles.
        # (Antes el return estaba arriba de esta consulta y nunca se ejecutaba: el menú mostraba también los no disponibles)
        $categorias = Categoria::with(['productos' => fn ($q) => $q->where('disponible', true)->orderBy('nombre')])
            ->orderBy('posicion')
            ->get();

        return view('menu', compact('categorias'));
    }
}

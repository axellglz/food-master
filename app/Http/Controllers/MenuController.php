<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categoria;

# En esta clase se realiza la lógica para mostrar el menú de la aplicación
class MenuController extends Controller
{

    # Esta funcion obtiene las categorías y sus productos asociados, ordenados por posición, 
    # y los pasa a la vista 'menu' para su visualización.
    public function index()
    {
        # En categorias se obtienen todas las categorías junto con sus productos asociados, 
        # ordenados por la columna 'posicion'.
        $categorias = Categoria::with('productos')
            ->orderBy('posicion') ->get();
        return view('menu', compact('categorias'));

        # Se obtiene todas las categorías junto con sus productos asociados que están disponibles,
        $categorias = Categoria::with(['productos' => fn ($q) => $q->where('disponible', true)])
            ->orderBy('posicion')
            ->get();
    }
}

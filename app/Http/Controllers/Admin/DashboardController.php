<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Mensaje;
use App\Models\Producto;

class DashboardController extends Controller
{
    # Muestra el panel principal del administrador con un resumen de cada sección
    public function index()
    {
        return view('admin.dashboard', [
            'sinLeer'     => Mensaje::where('leido', false)->count(),
            'productos'   => Producto::count(),
            'disponibles' => Producto::where('disponible', true)->count(),
            'categorias'  => Categoria::count(),
        ]);
    }
}

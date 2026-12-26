<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mensaje;

class DashboardController extends Controller
{
    # Muestra el panel principal del administrador
    public function index()
    {
        # Cuenta los mensajes que todavía no se han abierto
        $sinLeer = Mensaje::where('leido', false)->count();

        return view('admin.dashboard', compact('sinLeer'));
    }
}

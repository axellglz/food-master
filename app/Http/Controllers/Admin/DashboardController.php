<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EstadoReserva;
use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Mensaje;
use App\Models\Producto;
use App\Models\Reserva;
use App\Services\AgendaReservas;

class DashboardController extends Controller
{
    # Muestra el panel principal del administrador con un resumen de cada sección
    public function index(AgendaReservas $agenda)
    {
        $hoy = $agenda->hoy();

        return view('admin.dashboard', [
            'hoy'           => $hoy,
            # Reservas activas (no canceladas) de hoy y cuántas personas suman
            'reservasHoy'   => Reserva::activas()->whereDate('fecha', $hoy)->count(),
            'personasHoy'   => (int) Reserva::activas()->whereDate('fecha', $hoy)->sum('personas'),
            'porConfirmar'  => Reserva::where('estado', EstadoReserva::Pendiente)->whereDate('fecha', '>=', $hoy)->count(),
            'sinLeer'     => Mensaje::where('leido', false)->count(),
            'productos'   => Producto::count(),
            'disponibles' => Producto::where('disponible', true)->count(),
            'categorias'  => Categoria::count(),
        ]);
    }
}

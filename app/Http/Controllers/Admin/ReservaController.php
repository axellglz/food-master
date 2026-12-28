<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EstadoReserva;
use App\Http\Controllers\Controller;
use App\Models\Reserva;
use App\Services\AgendaReservas;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

# Reservas en el panel de administración
class ReservaController extends Controller
{
    public function __construct(private AgendaReservas $agenda) {}

    /**
     * Listado con filtros por fecha y estado.
     * Sin fecha, muestra las reservas de hoy en adelante (o todas si se marca "incluir pasadas").
     */
    public function index(Request $request)
    {
        $filtros = $request->validate([
            'fecha'   => ['nullable', 'date_format:Y-m-d'],
            'estado'  => ['nullable', Rule::enum(EstadoReserva::class)],
            'pasadas' => ['nullable', 'boolean'],
        ]);

        $fecha   = $filtros['fecha'] ?? null;
        $estado  = isset($filtros['estado']) ? EstadoReserva::from($filtros['estado']) : null;
        $pasadas = (bool) ($filtros['pasadas'] ?? false);

        $reservas = Reserva::query()
            ->when($fecha, fn ($q) => $q->whereDate('fecha', $fecha))
            ->when(! $fecha && ! $pasadas, fn ($q) => $q->whereDate('fecha', '>=', $this->agenda->hoy()))
            ->when($estado, fn ($q) => $q->where('estado', $estado))
            ->orderBy('fecha')
            ->orderBy('hora')
            ->paginate(20)
            ->withQueryString(); # conserva los filtros al cambiar de página

        # Ocupación por hora del día filtrado (para ver qué tan lleno está cada turno)
        $ocupacion = null;
        if ($fecha) {
            $porHora = $this->agenda->ocupacion($fecha);
            $ocupacion = collect($this->agenda->horasDelDia($fecha))
                ->map(fn ($hora) => ['hora' => $hora, 'personas' => $porHora[$hora] ?? 0])
                ->all();
        }

        return view('admin.reservas.index', [
            'reservas'   => $reservas,
            'fecha'      => $fecha,
            'estado'     => $estado,
            'pasadas'    => $pasadas,
            'estados'    => EstadoReserva::cases(),
            'ocupacion'  => $ocupacion,
            'cupo'       => $this->agenda->cupoPorHora(),
            'canceladas' => Reserva::where('estado', EstadoReserva::Cancelada)->count(),
        ]);
    }

    public function show(Reserva $reserva)
    {
        return view('admin.reservas.show', [
            'reserva' => $reserva,
            'libres'  => $this->agenda->lugaresLibres($reserva->fecha->toDateString(), $reserva->hora),
            'cupo'    => $this->agenda->cupoPorHora(),
        ]);
    }

    # Confirmar o cancelar una reserva
    public function actualizarEstado(Request $request, Reserva $reserva)
    {
        $datos = $request->validate([
            'estado' => ['required', Rule::enum(EstadoReserva::class)],
        ]);

        $nuevo = EstadoReserva::from($datos['estado']);

        if (! $reserva->estado->puedeCambiarA($nuevo)) {
            return back()->with('error', "Una reserva {$reserva->estado->etiqueta()} no puede pasar a {$nuevo->etiqueta()}.");
        }

        $reserva->update(['estado' => $nuevo]);

        $texto = $nuevo === EstadoReserva::Cancelada ? 'cancelada (su cupo quedó libre)' : 'confirmada';

        return back()->with('exito', "Reserva de {$reserva->nombre} {$texto}.");
    }

    # Elimina UNA reserva; solo se permite si está cancelada
    public function destroy(Reserva $reserva)
    {
        if ($reserva->estado !== EstadoReserva::Cancelada) {
            return back()->with('error', 'Solo se pueden eliminar reservas canceladas. Cancélala primero.');
        }

        $reserva->delete();

        return redirect()
            ->route('admin.reservas.index')
            ->with('exito', "Reserva de {$reserva->nombre} eliminada.");
    }

    # Elimina TODAS las reservas canceladas de una vez
    public function eliminarCanceladas()
    {
        $total = Reserva::where('estado', EstadoReserva::Cancelada)->delete();

        return redirect()
            ->route('admin.reservas.index')
            ->with('exito', $total > 0
                ? "Se eliminaron {$total} " . ($total === 1 ? 'reserva cancelada' : 'reservas canceladas') . '.'
                : 'No había reservas canceladas.');
    }
}

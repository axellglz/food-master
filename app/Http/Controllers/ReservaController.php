<?php

namespace App\Http\Controllers;

use App\Exceptions\CupoAgotadoException;
use App\Http\Requests\StoreReservaRequest;
use App\Mail\NuevaReserva;
use App\Services\AgendaReservas;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

# Reservas del lado público (lo que ve el cliente)
class ReservaController extends Controller
{
    # Laravel inyecta AgendaReservas automáticamente en el constructor
    public function __construct(private AgendaReservas $agenda) {}

    # Formulario de reserva
    public function create()
    {
        # Si la validación falló, se muestran los horarios de la fecha que eligió el cliente; si no, los de hoy
        $fecha = old('fecha');
        if (! is_string($fecha) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
            $fecha = $this->agenda->hoy();
        }

        return view('reservar', [
            'fecha'       => $fecha,
            'horas'       => $this->agenda->disponibilidad($fecha),
            'cerrado'     => $this->agenda->horasDelDia($fecha) === [],
            'fechaMinima' => $this->agenda->hoy(),
            'fechaMaxima' => $this->agenda->fechaLimite(),
            'maxPersonas' => config('reservas.max_personas'),
            'cupo'        => $this->agenda->cupoPorHora(),
        ]);
    }

    # JSON con los horarios y lugares libres de una fecha; lo pide el formulario al cambiar la fecha
    public function disponibilidad(Request $request)
    {
        $datos = $request->validate(['fecha' => ['required', 'date_format:Y-m-d']]);

        return response()->json([
            'fecha'   => $datos['fecha'],
            'cerrado' => $this->agenda->horasDelDia($datos['fecha']) === [],
            'horas'   => $this->agenda->disponibilidad($datos['fecha']),
        ]);
    }

    # Guarda la reserva (StoreReservaRequest ya validó los campos)
    public function store(StoreReservaRequest $request)
    {
        try {
            $reserva = $this->agenda->reservar($request->validated());
        } catch (CupoAgotadoException $e) {
            $mensaje = $e->lugaresLibres > 0
                ? "Solo quedan {$e->lugaresLibres} lugares a las {$e->hora}. Reduce el número de personas o elige otra hora."
                : "Ya no hay lugares a las {$e->hora}. Elige otra hora.";

            return back()->withInput()->withErrors(['hora' => $mensaje]);
        } catch (LockTimeoutException) {
            return back()->withInput()->withErrors(['hora' => 'Hay muchas reservas en este momento. Intenta de nuevo en unos segundos.']);
        }

        # Avisa al dueño por correo
        Mail::to(config('services.contacto.email'))->send(new NuevaReserva($reserva));

        $cuando = $reserva->fecha->translatedFormat('l j \d\e F') . ' a las ' . $reserva->hora;

        return redirect()
            ->route('reservas.create')
            ->with('exito', "¡Listo, {$reserva->nombre}! Recibimos tu reserva para {$reserva->personas} "
                . ($reserva->personas === 1 ? 'persona' : 'personas') . " el {$cuando}. Te contactaremos para confirmarla.");
    }
}

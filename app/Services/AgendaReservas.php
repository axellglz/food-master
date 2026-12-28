<?php

namespace App\Services;

use App\Enums\EstadoReserva;
use App\Exceptions\CupoAgotadoException;
use App\Models\Reserva;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Cache;

# Toda la lógica de horarios y cupo de las reservas vive aquí.
# Los controladores y la validación la usan; así la regla del cupo está en un solo lugar.
class AgendaReservas
{
    # "Ahora" en la zona horaria del restaurante
    public function ahora(): CarbonImmutable
    {
        return CarbonImmutable::now(config('reservas.zona_horaria'));
    }

    public function hoy(): string
    {
        return $this->ahora()->toDateString();
    }

    # Última fecha que se puede reservar (hoy + días de anticipación)
    public function fechaLimite(): string
    {
        return $this->ahora()->addDays(config('reservas.dias_anticipacion'))->toDateString();
    }

    public function cupoPorHora(): int
    {
        return config('reservas.cupo_por_hora');
    }

    # Todos los turnos de un día según el horario: ['07:00', '08:00', ...]. Vacío si ese día está cerrado.
    public function horasDelDia(string $fecha): array
    {
        $dia = CarbonImmutable::parse($fecha, config('reservas.zona_horaria'));
        $horario = config('reservas.horario')[$dia->dayOfWeekIso] ?? null;

        if (! $horario) {
            return [];
        }

        [$abre, $cierra] = $horario;
        $duracion = config('reservas.duracion_turno');

        $turno  = $dia->setTimeFromTimeString($abre);
        $ultimo = $dia->setTimeFromTimeString($cierra)->subMinutes($duracion);
        $horas  = [];

        while ($turno <= $ultimo) {
            $horas[] = $turno->format('H:i');
            $turno = $turno->addMinutes($duracion);
        }

        return $horas;
    }

    # Turnos que todavía se pueden reservar: quita los que ya pasaron o están muy cerca de "ahora"
    public function horasReservables(string $fecha): array
    {
        if ($fecha < $this->hoy() || $fecha > $this->fechaLimite()) {
            return [];
        }

        $minimo = $this->ahora()->addMinutes(config('reservas.minutos_anticipacion'));
        $zona   = config('reservas.zona_horaria');

        return array_values(array_filter(
            $this->horasDelDia($fecha),
            fn (string $hora) => CarbonImmutable::parse("{$fecha} {$hora}", $zona) >= $minimo,
        ));
    }

    # Personas ya reservadas (sin contar canceladas) por cada hora de un día: ['14:00' => 12, ...]
    public function ocupacion(string $fecha): array
    {
        return Reserva::activas()
            ->whereDate('fecha', $fecha)
            ->groupBy('hora')
            ->selectRaw('hora, SUM(personas) AS total')
            ->pluck('total', 'hora')
            ->map(fn ($total) => (int) $total)
            ->all();
    }

    public function lugaresLibres(string $fecha, string $hora): int
    {
        $ocupados = (int) Reserva::activas()->whereDate('fecha', $fecha)->where('hora', $hora)->sum('personas');

        return max(0, $this->cupoPorHora() - $ocupados);
    }

    # Lista para el formulario: [['hora' => '14:00', 'lugares' => 28], ...]
    public function disponibilidad(string $fecha): array
    {
        $ocupacion = $this->ocupacion($fecha);

        return array_map(fn (string $hora) => [
            'hora'    => $hora,
            'lugares' => max(0, $this->cupoPorHora() - ($ocupacion[$hora] ?? 0)),
        ], $this->horasReservables($fecha));
    }

    /**
     * Crea la reserva SOLO si todavía hay cupo.
     *
     * El candado (Cache::lock) hace que dos reservas para el mismo día y hora se procesen
     * una después de la otra. Sin él, dos clientes podrían leer "quedan 4 lugares" al mismo
     * tiempo, reservar 4 cada uno y pasarse del cupo.
     *
     * @throws CupoAgotadoException si no caben las personas
     * @throws \Illuminate\Contracts\Cache\LockTimeoutException si el candado tarda demasiado
     */
    public function reservar(array $datos): Reserva
    {
        $candado = Cache::lock("reservas:{$datos['fecha']}:{$datos['hora']}", 10);

        # block(5): espera hasta 5 segundos a que se libere el candado
        return $candado->block(5, function () use ($datos) {
            $libres = $this->lugaresLibres($datos['fecha'], $datos['hora']);

            if ($datos['personas'] > $libres) {
                throw new CupoAgotadoException($libres, $datos['hora']);
            }

            return Reserva::create([...$datos, 'estado' => EstadoReserva::Pendiente]);
        });
    }
}

<?php

namespace App\Enums;

# Estados posibles de una reserva.
# Un "enum respaldado" (backed enum) guarda el texto ('pendiente', ...) en la base
# y en PHP se usa como EstadoReserva::Pendiente, con autocompletado y sin errores de dedo.
enum EstadoReserva: string
{
    case Pendiente  = 'pendiente';
    case Confirmada = 'confirmada';
    case Cancelada  = 'cancelada';

    # Texto para mostrar en pantalla
    public function etiqueta(): string
    {
        return match ($this) {
            self::Pendiente  => 'Pendiente',
            self::Confirmada => 'Confirmada',
            self::Cancelada  => 'Cancelada',
        };
    }

    # Clase CSS de la etiqueta de color
    public function clase(): string
    {
        return match ($this) {
            self::Pendiente  => 'etiqueta-pendiente',
            self::Confirmada => 'etiqueta-ok',
            self::Cancelada  => 'etiqueta-off',
        };
    }

    # Cambios de estado permitidos:
    #   pendiente  -> confirmada o cancelada
    #   confirmada -> cancelada
    #   cancelada  -> ninguno (solo se puede eliminar). Así una cancelada nunca "revive"
    #                 y le quita lugar a alguien que ya reservó ese horario.
    public function puedeCambiarA(self $nuevo): bool
    {
        return match ($this) {
            self::Pendiente  => in_array($nuevo, [self::Confirmada, self::Cancelada], true),
            self::Confirmada => $nuevo === self::Cancelada,
            self::Cancelada  => false,
        };
    }
}

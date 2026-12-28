<?php

namespace App\Exceptions;

use RuntimeException;

# Se lanza cuando ya no caben las personas solicitadas en ese horario.
# Lleva cuántos lugares quedan para mostrar un mensaje útil ("Solo quedan 3 lugares").
class CupoAgotadoException extends RuntimeException
{
    public function __construct(public readonly int $lugaresLibres, public readonly string $hora)
    {
        parent::__construct("Cupo insuficiente a las {$hora}: quedan {$lugaresLibres} lugares.");
    }
}

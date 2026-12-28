<?php

namespace App\Models;

use App\Enums\EstadoReserva;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $fillable = ['nombre', 'email', 'telefono', 'fecha', 'hora', 'personas', 'comentarios', 'estado'];

    # casts convierte las columnas al leerlas:
    #  - fecha   -> objeto Carbon (para ->format(), ->isToday(), ...)
    #  - estado  -> EstadoReserva (enum), así $reserva->estado->etiqueta() funciona directo
    protected function casts(): array
    {
        return [
            'fecha'    => 'date',
            'personas' => 'integer',
            'estado'   => EstadoReserva::class,
        ];
    }

    # Reservas que ocupan cupo: todas menos las canceladas.  Uso: Reserva::activas()->...
    public function scopeActivas(Builder $query): Builder
    {
        return $query->where('estado', '!=', EstadoReserva::Cancelada);
    }
}

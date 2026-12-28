{{-- Botones de acción de una reserva (se usan en el listado y en el detalle).
     Solo aparecen los cambios de estado permitidos por EstadoReserva::puedeCambiarA() --}}
@php($Estado = \App\Enums\EstadoReserva::class)

@if ($reserva->estado->puedeCambiarA($Estado::Confirmada))
    <form action="{{ route('admin.reservas.estado', $reserva) }}" method="POST">
        @csrf
        @method('PATCH')
        <input type="hidden" name="estado" value="{{ $Estado::Confirmada->value }}">
        <button type="submit" class="boton boton-chico boton-exito">Confirmar</button>
    </form>
@endif

@if ($reserva->estado->puedeCambiarA($Estado::Cancelada))
    <form action="{{ route('admin.reservas.estado', $reserva) }}" method="POST"
          data-confirm="¿Cancelar la reserva de {{ $reserva->nombre }}? Su lugar quedará libre.">
        @csrf
        @method('PATCH')
        <input type="hidden" name="estado" value="{{ $Estado::Cancelada->value }}">
        <button type="submit" class="boton boton-chico boton-cancelar">Cancelar</button>
    </form>
@endif

{{-- Eliminar solo existe para las canceladas --}}
@if ($reserva->estado === $Estado::Cancelada)
    <form action="{{ route('admin.reservas.destroy', $reserva) }}" method="POST"
          data-confirm="¿Eliminar definitivamente esta reserva cancelada?">
        @csrf
        @method('DELETE')
        <button type="submit" class="boton boton-chico boton-peligro">Eliminar</button>
    </form>
@endif

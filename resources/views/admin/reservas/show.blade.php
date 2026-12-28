{{-- Detalle de una reserva --}}
@extends('layouts.admin')

@section('title', 'Reserva de ' . $reserva->nombre)

@section('content')
<div class="reservas-admin reserva-detalle">
    <a href="{{ route('admin.reservas.index') }}" class="enlace-volver">&larr; Volver a reservas</a>

    <article class="reserva-ficha">
        <header class="reserva-ficha-encabezado">
            <h1>Reserva de {{ $reserva->nombre }}</h1>
            <span class="etiqueta {{ $reserva->estado->clase() }}">{{ $reserva->estado->etiqueta() }}</span>
        </header>

        <dl class="reserva-datos">
            <div>
                <dt>Fecha y hora</dt>
                <dd>{{ ucfirst($reserva->fecha->translatedFormat('l j \d\e F \d\e Y')) }}, {{ $reserva->hora }}</dd>
            </div>
            <div>
                <dt>Personas</dt>
                <dd>{{ $reserva->personas }}</dd>
            </div>
            <div>
                <dt>Cupo de ese horario</dt>
                <dd>{{ $cupo - $libres }} de {{ $cupo }} lugares ocupados ({{ $libres }} libres)</dd>
            </div>
            <div>
                <dt>Correo</dt>
                <dd><a href="mailto:{{ $reserva->email }}?subject={{ rawurlencode('Tu reserva en Food Master') }}">{{ $reserva->email }}</a></dd>
            </div>
            <div>
                <dt>Teléfono</dt>
                {{-- tel: abre la app de llamadas en el celular --}}
                <dd><a href="tel:{{ preg_replace('/[^0-9+]/', '', $reserva->telefono) }}">{{ $reserva->telefono }}</a></dd>
            </div>
            <div>
                <dt>Recibida</dt>
                <dd>{{ $reserva->created_at->format('d/m/Y H:i') }}</dd>
            </div>
            @if ($reserva->comentarios)
                <div class="reserva-comentarios">
                    <dt>Comentarios</dt>
                    <dd>{{ $reserva->comentarios }}</dd>
                </div>
            @endif
        </dl>

        <div class="acciones">
            @include('admin.reservas._acciones')
        </div>
    </article>
</div>
@endsection

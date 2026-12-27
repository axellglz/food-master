{{-- Detalle de un mensaje de contacto --}}
@extends('layouts.admin')

@section('title', 'Mensaje de ' . $mensaje->nombre)

@section('content')
    <section class="seccion">
        <p><a href="{{ route('admin.mensajes.index') }}">&larr; Volver a mensajes</a></p>
        <h1>Mensaje de {{ $mensaje->nombre }}</h1>

        <dl class="detalle">
            <dt>Email</dt>
            <dd>{{ $mensaje->email }}</dd>

            @if ($mensaje->telefono)
                <dt>Teléfono</dt>
                <dd>{{ $mensaje->telefono }}</dd>
            @endif

            <dt>Fecha</dt>
            <dd>{{ $mensaje->created_at->format('d/m/Y H:i') }}</dd>

            <dt>Mensaje</dt>
            {{-- white-space: pre-line (en .detalle-mensaje) respeta los saltos de línea que escribió el cliente --}}
            <dd class="detalle-mensaje">{{ $mensaje->mensaje }}</dd>
        </dl>

        <div class="acciones">
            {{-- mailto: abre el programa de correo con el destinatario y el asunto ya puestos --}}
            <a href="mailto:{{ $mensaje->email }}?subject={{ rawurlencode('Re: tu mensaje a Food Master') }}" class="boton boton-solido">Responder</a>

            {{-- Los formularios HTML solo saben GET y POST; @method('DELETE') le dice a Laravel que lo trate como DELETE --}}
            <form action="{{ route('admin.mensajes.destroy', $mensaje) }}" method="POST"
                  onsubmit="return confirm('¿Eliminar este mensaje? No se puede deshacer.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="boton boton-peligro">Eliminar</button>
            </form>
        </div>
    </section>
@endsection

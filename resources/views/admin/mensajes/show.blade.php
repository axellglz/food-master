{{-- Detalle de un mensaje de contacto --}}
@extends('layouts.admin')

@section('title', 'Mensaje de ' . $mensaje->nombre)

@section('content')
<div class="mensaje-detalle">
    <a href="{{ route('admin.mensajes.index') }}" class="enlace-volver">&larr; Volver a mensajes</a>

    <article class="mensaje-ficha">
        <header class="mensaje-encabezado">
            {{-- Avatar con la inicial del cliente; mb_ para que funcione con acentos --}}
            <span class="mensaje-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($mensaje->nombre, 0, 1)) }}</span>
            <div class="mensaje-remitente">
                <h1>{{ $mensaje->nombre }}</h1>
                <p>
                    <time datetime="{{ $mensaje->created_at->toIso8601String() }}">{{ $mensaje->created_at->format('d/m/Y H:i') }}</time>
                    &middot; {{ $mensaje->created_at->diffForHumans() }}
                </p>
            </div>
        </header>

        <div class="mensaje-contacto">
            <a href="mailto:{{ $mensaje->email }}?subject={{ rawurlencode('Re: tu mensaje a Food Master') }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="m4 7.5 8 5.5 8-5.5"/></svg>
                <span>{{ $mensaje->email }}</span>
            </a>
            @if ($mensaje->telefono)
                {{-- tel: abre la app de llamadas en el celular --}}
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $mensaje->telefono) }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.5 3.5h3l1.5 4.5-2 1.5a12 12 0 0 0 5.5 5.5l1.5-2 4.5 1.5v3a2 2 0 0 1-2.2 2A16.5 16.5 0 0 1 4.5 5.7a2 2 0 0 1 2-2.2Z"/></svg>
                    <span>{{ $mensaje->telefono }}</span>
                </a>
            @endif
        </div>

        <section class="mensaje-cuerpo" aria-labelledby="mensaje-titulo">
            <h2 id="mensaje-titulo">Mensaje</h2>
            {{-- white-space: pre-line (en .mensaje-texto) respeta los saltos de línea que escribió el cliente --}}
            <p class="mensaje-texto">{{ $mensaje->mensaje }}</p>
        </section>

        <div class="acciones">
            {{-- mailto: abre el programa de correo con el destinatario y el asunto ya puestos --}}
            <a href="mailto:{{ $mensaje->email }}?subject={{ rawurlencode('Re: tu mensaje a Food Master') }}" class="boton boton-solido">Responder</a>

            {{-- Los formularios HTML solo saben GET y POST; @method('DELETE') le dice a Laravel que lo trate como DELETE --}}
            <form action="{{ route('admin.mensajes.destroy', $mensaje) }}" method="POST"
                  data-confirm="¿Eliminar este mensaje? No se puede deshacer.">
                @csrf
                @method('DELETE')
                <button type="submit" class="boton mensaje-eliminar">Eliminar</button>
            </form>
        </div>
    </article>
</div>
@endsection

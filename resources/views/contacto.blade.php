{{-- Página de contacto: formulario que envía los datos a ContactoController@store --}}
@extends('layouts.app')

@section('title', 'Contacto')

@section('content')
    {{-- Reutiliza los estilos y la animación GSAP de la tarjeta de Reservas (.reserva-tarjeta en app.js) --}}
    <section class="reserva-tarjeta contacto-tarjeta">
        <div class="reserva-panel">
            <h1>Contacto</h1>
            <p>¿Tienes alguna pregunta? Escríbenos y te responderemos pronto.</p>

            <ul class="reserva-puntos contacto-datos">
                <li>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s7-6.2 7-11.5a7 7 0 0 0-14 0C5 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
                    <div>
                        <strong>Ubicación</strong>
                        <span>Calle Falsa 123</span>
                    </div>
                </li>
                {{-- TODO: reemplazar teléfono y correo de ejemplo por los reales --}}
                <li>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 3h4l2 5-2.5 1.5a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2z"/></svg>
                    <div>
                        <strong>Teléfono</strong>
                        <span>000 000 0000</span>
                    </div>
                </li>
                <li>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                    <div>
                        <strong>Correo</strong>
                        <span>correo@example.com</span>
                    </div>
                </li>
                <li>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                    <div>
                        <strong>Horario de atención</strong>
                        <span><a href="{{ route('home') }}">Consulta el horario en Inicio</a></span>
                    </div>
                </li>
            </ul>
        </div>

        <div class="reserva-contenido">
            {{-- Mensaje de éxito: el controlador lo guarda en la sesión con ->with('exito', ...) --}}
            @if (session('exito'))
                <div class="alerta-exito">{{ session('exito') }}</div>
            @endif

            {{-- El formulario se envía por POST a la ruta 'contacto.store' --}}
            <form action="{{ route('contacto.store') }}" method="POST" class="formulario reserva-formulario contacto-formulario" novalidate>
                {{-- @csrf agrega un token oculto que protege el formulario contra ataques CSRF (sin él, Laravel responde 419) --}}
                @csrf

                <div class="campo">
                    <label for="nombre">Nombre *</label>
                    {{-- old('nombre') vuelve a llenar el campo si la validación falla --}}
                    <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" maxlength="100" required>
                    {{-- @error muestra el mensaje de error de validación de este campo --}}
                    @error('nombre')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="campos-fila contacto-fila">
                    <div class="campo">
                        <label for="email">Correo electrónico *</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                        @error('email')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="campo">
                        <label for="telefono">Teléfono (opcional)</label>
                        <input type="tel" id="telefono" name="telefono" value="{{ old('telefono') }}" maxlength="20">
                        @error('telefono')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="campo">
                    <label for="mensaje">Mensaje *</label>
                    <textarea id="mensaje" name="mensaje" rows="5" minlength="10" maxlength="2000" required>{{ old('mensaje') }}</textarea>
                    @error('mensaje')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="boton boton-solido reserva-boton">Enviar mensaje</button>
            </form>
        </div>
    </section>
@endsection

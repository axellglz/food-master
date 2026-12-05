{{-- Página de contacto: formulario que envía los datos a ContactoController@store --}}
@extends('layouts.app')

@section('title', 'Contacto')

@section('content')
    <section class="seccion">
        <h1>Contacto</h1>
        <p>¿Tienes alguna pregunta o quieres hacer una reservación? Escríbenos.</p>

        {{-- Mensaje de éxito: el controlador lo guarda en la sesión con ->with('exito', ...) --}}
        @if (session('exito'))
            <div class="alerta-exito">{{ session('exito') }}</div>
        @endif

        {{-- El formulario se envía por POST a la ruta 'contacto.store' --}}
        <form action="{{ route('contacto.store') }}" method="POST" class="formulario" novalidate>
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

            <div class="campo">
                <label for="mensaje">Mensaje *</label>
                <textarea id="mensaje" name="mensaje" rows="5" minlength="10" maxlength="2000" required>{{ old('mensaje') }}</textarea>
                @error('mensaje')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="boton boton-solido">Enviar mensaje</button>
        </form>
    </section>
@endsection

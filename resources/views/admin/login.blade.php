{{-- Formulario de inicio de sesión del administrador --}}
@extends('layouts.admin')

@section('title', 'Iniciar sesión')

@section('content')
    <section class="login-caja">
        <h1>Panel de administración</h1>
        <p>Inicia sesión para continuar.</p>

        {{-- Se envía por POST a la ruta 'admin.login.submit' (/admin/login), que atiende LoginController@store --}}
        <form action="{{ route('admin.login.submit') }}" method="POST" class="formulario" novalidate>
            @csrf

            <div class="campo">
                <label for="email">Correo electrónico</label>
                {{-- old('email') conserva el correo si el login falla (la contraseña nunca se repite, por seguridad) --}}
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                {{-- Aquí aparece tanto el error de validación como "Correo o contraseña incorrectos." --}}
                @error('email')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="campo">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" required autocomplete="current-password">
                @error('password')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="boton boton-solido">Entrar</button>
        </form>
    </section>
@endsection

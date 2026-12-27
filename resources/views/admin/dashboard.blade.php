{{-- Panel principal del administrador (solo accesible con sesión iniciada) --}}
@extends('layouts.app')

@section('title', 'Panel')

@section('content')
    <section class="seccion">
        {{-- auth()->user() devuelve el usuario que inició sesión --}}
        <h1>Hola, {{ auth()->user()->name }}</h1>
        <p>Bienvenido al panel de administración de Food Master.</p>

        {{-- $sinLeer viene del DashboardController --}}
        <div class="tarjeta resumen">
            <span class="resumen-numero">{{ $sinLeer }}</span>
            <span>{{ $sinLeer === 1 ? 'mensaje sin leer' : 'mensajes sin leer' }}</span>
            <a href="{{ route('admin.mensajes.index') }}">Ver mensajes &rarr;</a>
        </div>

        <p><a href="{{ route('admin.productos.index') }}" class="boton boton-solido">Administrar productos</a></p>

        {{-- El logout es un formulario POST con @csrf (no un enlace),
             así nadie puede cerrarte la sesión con solo hacerte abrir un link --}}
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="boton boton-solido">Cerrar sesión</button>
        </form>
    </section>
@endsection

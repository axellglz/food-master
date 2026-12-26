{{-- Panel principal del administrador (solo accesible con sesión iniciada) --}}
@extends('layouts.app')

@section('title', 'Panel')

@section('content')
    <section class="seccion">
        {{-- auth()->user() devuelve el usuario que inició sesión --}}
        <h1>Hola, {{ auth()->user()->name }}</h1>
        <p>Bienvenido al panel de administración de Food Master.</p>

        {{-- El logout es un formulario POST con @csrf (no un enlace),
             así nadie puede cerrarte la sesión con solo hacerte abrir un link --}}
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="boton boton-solido">Cerrar sesión</button>
        </form>
    </section>
@endsection

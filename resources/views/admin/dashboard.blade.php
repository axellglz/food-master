{{-- Panel principal del administrador (solo accesible con sesión iniciada) --}}
@extends('layouts.admin')

@section('title', 'Inicio')

@section('content')
    {{-- auth()->user() devuelve el usuario que inició sesión --}}
    <h1>Hola, {{ auth()->user()->name }}</h1>
    <p>Bienvenido al panel de administración de Food Master.</p>

    {{-- Resumen de cada sección; los números vienen del DashboardController --}}
    <div class="resumenes">
        <a href="{{ route('admin.mensajes.index') }}" @class(['resumen', 'resumen-alerta' => $sinLeer > 0])>
            <span class="resumen-numero">{{ $sinLeer }}</span>
            <span>{{ $sinLeer === 1 ? 'mensaje sin leer' : 'mensajes sin leer' }}</span>
        </a>

        <a href="{{ route('admin.productos.index') }}" class="resumen">
            <span class="resumen-numero">{{ $productos }}</span>
            <span>productos ({{ $disponibles }} disponibles)</span>
        </a>

        <a href="{{ route('admin.categorias.index') }}" class="resumen">
            <span class="resumen-numero">{{ $categorias }}</span>
            <span>categorías</span>
        </a>
    </div>

    <div class="acciones">
        <a href="{{ route('admin.productos.create') }}" class="boton boton-solido">+ Nuevo producto</a>
        <a href="{{ route('admin.categorias.create') }}" class="boton boton-solido">+ Nueva categoría</a>
    </div>
@endsection

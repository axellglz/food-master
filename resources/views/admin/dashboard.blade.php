{{-- Panel principal del administrador (solo accesible con sesión iniciada) --}}
@extends('layouts.admin')

@section('title', 'Inicio')

@section('content')
    <div class="inicio">
        {{-- auth()->user() devuelve el usuario que inició sesión --}}
        <header class="inicio-encabezado">
            <h1>Hola, {{ auth()->user()->name }}</h1>
            <p>Bienvenido al panel de administración de Food Master.</p>
        </header>

        {{-- Resumen de cada sección; los números vienen del DashboardController --}}
        <div class="resumenes">
            <a href="{{ route('admin.reservas.index', ['fecha' => $hoy]) }}" class="resumen">
                <span class="inicio-icono" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg></span>
                <span class="resumen-numero">{{ $reservasHoy }}</span>
                <span class="resumen-texto">{{ $reservasHoy === 1 ? 'reserva hoy' : 'reservas hoy' }} ({{ $personasHoy }} personas)</span>
            </a>

            <a href="{{ route('admin.reservas.index', ['estado' => 'pendiente']) }}" @class(['resumen', 'resumen-alerta' => $porConfirmar > 0])>
                <span class="inicio-icono" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span>
                <span class="resumen-numero">{{ $porConfirmar }}</span>
                <span class="resumen-texto">por confirmar</span>
            </a>

            <a href="{{ route('admin.mensajes.index') }}" @class(['resumen', 'resumen-alerta' => $sinLeer > 0])>
                <span class="inicio-icono" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></span>
                <span class="resumen-numero">{{ $sinLeer }}</span>
                <span class="resumen-texto">{{ $sinLeer === 1 ? 'mensaje sin leer' : 'mensajes sin leer' }}</span>
            </a>

            <a href="{{ route('admin.productos.index') }}" class="resumen">
                <span class="inicio-icono" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M7 3v18M4 3v5a3 3 0 0 0 6 0V3M17 21V3c-2.5 1.5-3.5 4-3.5 7v3H17"/></svg></span>
                <span class="resumen-numero">{{ $productos }}</span>
                <span class="resumen-texto">productos ({{ $disponibles }} disponibles)</span>
            </a>

            <a href="{{ route('admin.categorias.index') }}" class="resumen">
                <span class="inicio-icono" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 12V4a1 1 0 0 1 1-1h8l9 9-9 9z"/><path d="M7.5 7.5h.01"/></svg></span>
                <span class="resumen-numero">{{ $categorias }}</span>
                <span class="resumen-texto">categorías</span>
            </a>
        </div>

        <div class="acciones-rapidas">
            <a href="{{ route('admin.productos.create') }}" class="accion-rapida">
                <span class="inicio-icono" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg></span>
                <span>Nuevo producto</span>
            </a>
            <a href="{{ route('admin.categorias.create') }}" class="accion-rapida">
                <span class="inicio-icono" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg></span>
                <span>Nueva categoría</span>
            </a>
        </div>
    </div>
@endsection

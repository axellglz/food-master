<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- noindex: que los buscadores no muestren las páginas del panel --}}
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Panel') | Admin Food Master</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin">
    <header class="admin-header">
        <a href="{{ route('admin.dashboard') }}" class="admin-marca">Food Master <span>Panel</span></a>

        {{-- El menú y el botón de salir solo se muestran con sesión iniciada (en el login no) --}}
        @auth
            <nav class="admin-nav" aria-label="Menú del panel">
                {{-- routeIs('admin.productos.*') marca la sección activa en todas sus páginas (listado, crear, editar) --}}
                <a href="{{ route('admin.dashboard') }}" @class(['activo' => request()->routeIs('admin.dashboard')])>Inicio</a>
                <a href="{{ route('admin.productos.index') }}" @class(['activo' => request()->routeIs('admin.productos.*')])>Productos</a>
                <a href="{{ route('admin.categorias.index') }}" @class(['activo' => request()->routeIs('admin.categorias.*')])>Categorías</a>
                <a href="{{ route('admin.reservas.index') }}" @class(['activo' => request()->routeIs('admin.reservas.*')])>
                    Reservas
                    {{-- Reservas pendientes de hoy en adelante --}}
                    @if ($reservasPendientes > 0)
                        <span class="insignia">{{ $reservasPendientes }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.mensajes.index') }}" @class(['activo' => request()->routeIs('admin.mensajes.*')])>
                    Mensajes
                    {{-- $mensajesSinLeer lo comparte un View Composer en AppServiceProvider --}}
                    @if ($mensajesSinLeer > 0)
                        <span class="insignia">{{ $mensajesSinLeer }}</span>
                    @endif
                </a>
            </nav>

            <div class="admin-usuario">
                <a href="{{ route('home') }}" target="_blank" rel="noopener">Ver sitio &#8599;</a>
                <span class="admin-nombre">{{ auth()->user()->name }}</span>
                {{-- El logout es un formulario POST con @csrf, no un enlace --}}
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="boton boton-chico boton-claro">Cerrar sesión</button>
                </form>
            </div>
        @endauth
    </header>

    <main class="admin-main">
        {{-- Avisos de una sola vez (flash) que mandan los controladores con ->with('exito'|'error', ...) --}}
        @if (session('exito'))
            <div class="alerta-exito" role="status">{{ session('exito') }}</div>
        @endif
        @if (session('error'))
            <div class="alerta-error" role="alert">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    @auth
        {{-- Modal de confirmación único: lo abre app.js con cualquier <form data-confirm="mensaje"> --}}
        <dialog class="modal-confirmar" id="modal-confirmar" role="alertdialog" data-lenis-prevent
                aria-labelledby="modal-confirmar-titulo" aria-describedby="modal-confirmar-mensaje">
            <div class="modal-tarjeta">
                <span class="modal-icono" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M12 3.5 2.5 20h19L12 3.5Z"/><path d="M12 10v4.5M12 17.3v.1"/></svg>
                </span>
                <h2 id="modal-confirmar-titulo">Confirma la acción</h2>
                <p id="modal-confirmar-mensaje"></p>
                <div class="modal-botones">
                    <button type="button" class="boton modal-volver">Volver</button>
                    <button type="button" class="boton modal-aceptar">Sí, confirmar</button>
                </div>
            </div>
        </dialog>
    @endauth
</body>
</html>

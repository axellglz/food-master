<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Food Master') | Food Master</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="navbar">
        <nav>
            <a href="{{ route('home') }}" class="marca">Food Master</a>
            <ul>
                
                {{-- Se crean enlaces a las rutas 'home' y 'menu' utilizando la función route() de Laravel --}}
                <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'activo' : '' }}">Inicio</a></li>
                <li><a href="{{ route('menu') }}" class="{{ request()->routeIs('menu') ? 'activo' : '' }}">Menú</a></li>
                <li><a href="{{ route('reservas.create') }}" class="{{ request()->routeIs('reservas.*') ? 'activo' : '' }}">Reservar</a></li>
                <li><a href="{{ route('contacto') }}" class="{{ request()->routeIs('contacto') ? 'activo' : '' }}">Contacto</a></li>
            </ul>
        </nav>
    </header>

    {{-- Sección opcional de ancho completo (por ejemplo, el hero de la página de inicio) --}}
    @yield('hero')

    <main>
        @yield('content')
    </main>

    <footer>
        {{-- Tu turno: nombre del café, dirección, año con {{ date('Y') }} --}}
        {{-- Se muestra el nombre del café, la dirección y el año actual utilizando la función date() de PHP --}}
        <p>Restaurante Food Master - Calle Falsa 123, Ciudad, País - &copy; {{ date('Y') }}</p>
    </footer>
</body>
</html>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Food Master') | Food Master</title>
</head>
<body>
    <header>
        <nav>
            {{-- Tu turno: enlaces a Inicio y Menú usando route() --}}
            <ul>
                {{-- Se crean enlaces a las rutas 'home' y 'menu' utilizando la función route() de Laravel --}}
                <li><a href="{{ route('home') }}">Inicio</a></li>
                <li><a href="{{ route('menu') }}">Menú</a></li>
            </ul>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        {{-- Tu turno: nombre del café, dirección, año con {{ date('Y') }} --}}
        {{-- Se muestra el nombre del café, la dirección y el año actual utilizando la función date() de PHP --}}
        <p>Café Food Master - Calle Falsa 123, Ciudad, País - &copy; {{ date('Y') }}</p>
    </footer>
</body>
</html>
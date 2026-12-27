{{-- Página de inicio: extiende el layout base --}}
@extends('layouts.app')

@section('title', 'Inicio')

{{-- El hero va en su propia sección para que ocupe todo el ancho, fuera del <main> --}}
@section('hero')
    <section class="hero">
        <h1>Restaurante Food Master</h1>
        <p>El mejor restaurante de la ciudad</p>
        {{-- Botón que lleva a la ruta 'menu' --}}
        <a href="{{ route('menu') }}" class="boton">Ver menú</a>
    </section>
@endsection

@section('content')
    {{-- ===== Productos destacados ===== --}}
    <section class="seccion">
        <h2>Destacados</h2>

        {{-- El contenedor .tarjetas usa CSS grid para acomodar las tarjetas automáticamente --}}
        <div class="tarjetas">
            {{-- El foreach recorre los productos destacados que envía el HomeController --}}
            @foreach($productosDestacados as $producto)
                <article class="tarjeta">
                    {{-- Foto del producto; si no tiene, un recuadro café con la inicial --}}
                    @if ($producto->imagen_url)
                        <img src="{{ $producto->imagen_url }}" alt="{{ $producto->nombre }}" class="tarjeta-imagen" loading="lazy">
                    @else
                        <div class="tarjeta-imagen tarjeta-imagen-vacia" aria-hidden="true">{{ mb_substr($producto->nombre, 0, 1) }}</div>
                    @endif

                    {{-- Se accede a la categoría del producto mediante la relación belongsTo --}}
                    <span class="tarjeta-categoria">{{ $producto->categoria->nombre }}</span>
                    <h3>{{ $producto->nombre }}</h3>
                    <p>{{ $producto->descripcion }}</p>
                    <span class="precio">${{ number_format($producto->precio, 2) }}</span>
                </article>
            @endforeach
        </div>
    </section>

    {{-- ===== Horario y ubicación ===== --}}
    {{-- Por ahora está escrito directo en el HTML; más adelante vendrá de la base de datos --}}
    <section class="seccion info">
        <div>
            <h2>Horario</h2>
            <ul class="horario">
                <li><span>Lunes a viernes</span> <span>7:00 – 21:00</span></li>
                <li><span>Sábado</span> <span>8:00 – 22:00</span></li>
                <li><span>Domingo</span> <span>9:00 – 15:00</span></li>
            </ul>
        </div>
        <div>
            <h2>Ubicación</h2>
            <p>Calle Falsa 123, Ciudad, País</p>
        </div>
    </section>
@endsection

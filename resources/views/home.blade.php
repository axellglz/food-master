{{-- Página de inicio: extiende el layout base --}}
@extends('layouts.app')

@section('title', 'Inicio')

{{-- El hero va en su propia sección para que ocupe todo el ancho, fuera del <main> --}}
@section('hero')
    <section class="hero">
        <h1>Restaurante Food Master</h1>
        <p>El mejor restaurante de la ciudad</p>
        {{-- Botón que lleva a la ruta 'menu' --}}
        <div class="hero-botones">
            <a href="{{ route('menu') }}" class="boton">Ver menú</a>
            <a href="{{ route('reservas.create') }}" class="boton boton-contorno">Reservar mesa</a>
        </div>
    </section>
@endsection

@section('content')
    {{-- ===== Productos destacados ===== --}}
    <section class="seccion">
        <h2>Destacados</h2>

        {{-- Carrusel con autoplay: cada indicador se llena (estilo historias) antes de pasar al siguiente --}}
        <div class="carrusel" role="region" aria-roledescription="carrusel" aria-label="Platillos destacados">
            <div class="carrusel-pista" aria-live="polite">
                {{-- El foreach recorre los productos destacados que envía el HomeController --}}
                @foreach($productosDestacados as $producto)
                    <article class="carrusel-slide" aria-roledescription="diapositiva"
                             aria-label="{{ $loop->iteration }} de {{ $loop->count }}" @unless($loop->first) aria-hidden="true" @endunless>
                        {{-- Foto del producto; si no tiene, un recuadro café con la inicial --}}
                        <div class="carrusel-media">
                            @if ($producto->imagen_url)
                                <img src="{{ $producto->imagen_url }}" alt="{{ $producto->nombre }}" class="carrusel-imagen" loading="lazy">
                            @else
                                <div class="carrusel-imagen carrusel-imagen-vacia" aria-hidden="true">{{ mb_substr($producto->nombre, 0, 1) }}</div>
                            @endif
                        </div>

                        <div class="carrusel-cuerpo">
                            {{-- Se accede a la categoría del producto mediante la relación belongsTo --}}
                            <span class="carrusel-categoria">{{ $producto->categoria->nombre }}</span>
                            <h3>{{ $producto->nombre }}</h3>
                            <p>{{ $producto->descripcion }}</p>
                            <span class="carrusel-precio">${{ number_format($producto->precio, 2) }}</span>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($productosDestacados->count() > 1)
                <div class="carrusel-indicadores">
                    @foreach($productosDestacados as $producto)
                        <button type="button" class="carrusel-indicador" aria-label="Ver {{ $producto->nombre }}"
                                @if($loop->first) aria-current="true" @endif>
                            <span class="carrusel-relleno"></span>
                        </button>
                    @endforeach
                </div>
            @endif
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

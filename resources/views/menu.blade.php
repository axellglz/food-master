{{-- Menú público: una sección por categoría, con una tarjeta por producto --}}
@extends('layouts.app')

@section('title', 'Menú')

@section('content')
    {{-- Es un <div> y no un <header>: la regla "header { ... }" del CSS es para el navbar y le pondría su fondo --}}
    <div class="menu-encabezado">
        <h1>Nuestro menú</h1>
        <p>Platillos preparados al momento con ingredientes frescos.</p>
    </div>

    {{-- Índice de categorías: cada enlace salta a su sección usando el slug como ancla (#pizzas).
         El pulgar elástico (indicador activo) lo agrega app.js dentro de .menu-indice-pista --}}
    <nav class="menu-indice" aria-label="Categorías del menú">
        <div class="menu-indice-pista">
            @foreach ($categorias as $categoria)
                <a href="#{{ $categoria->slug }}" class="menu-indice-item" @if ($loop->first) aria-current="true" @endif>{{ $categoria->nombre }}</a>
            @endforeach
        </div>
    </nav>

    {{-- El foreach recorre la lista de categorías (ya vienen ordenadas por posición) --}}
    @foreach ($categorias as $categoria)
        {{-- id = slug, para que el índice de arriba pueda saltar aquí --}}
        <section class="menu-categoria" id="{{ $categoria->slug }}">
            <div class="menu-categoria-titulo">
                <h2>{{ $categoria->nombre }}</h2>
                <span class="menu-categoria-contador">{{ $categoria->productos->count() }} {{ $categoria->productos->count() === 1 ? 'platillo' : 'platillos' }}</span>
            </div>

            {{-- Mismo grid que los destacados de Inicio: las tarjetas se acomodan solas según el ancho --}}
            <div class="menu-grid">
                {{-- El forelse recorre los productos disponibles de la categoría --}}
                @forelse ($categoria->productos as $producto)
                    <article class="platillo">
                        <div class="platillo-media">
                            @if ($producto->imagen_url)
                                <img src="{{ $producto->imagen_url }}" alt="{{ $producto->nombre }}" class="platillo-imagen" loading="lazy">
                            @else
                                {{-- Sin foto: recuadro café con la inicial del platillo --}}
                                <div class="platillo-imagen platillo-imagen-vacia" aria-hidden="true">{{ mb_substr($producto->nombre, 0, 1) }}</div>
                            @endif
                        </div>

                        <div class="platillo-cuerpo">
                            <div class="platillo-titulo">
                                <h3>{{ $producto->nombre }}</h3>
                                <span class="platillo-precio">${{ number_format($producto->precio, 2) }}</span>
                            </div>

                            @if ($producto->descripcion)
                                <p class="platillo-descripcion">{{ $producto->descripcion }}</p>
                            @endif

                            {{-- Ingredientes como etiquetas; $producto->ingredientes ya es un arreglo gracias al cast 'array' --}}
                            @if (! empty($producto->ingredientes))
                                <ul class="ingredientes" aria-label="Ingredientes">
                                    @foreach ($producto->ingredientes as $ingrediente)
                                        <li>{{ $ingrediente }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </article>
                {{-- El empty se ejecuta si la categoría no tiene productos disponibles --}}
                @empty
                    <p class="menu-vacio">Próximamente nuevos platillos en esta categoría.</p>
                @endforelse
            </div>
        </section>
    @endforeach
@endsection

{{-- El @extends('layouts.app') indica que esta vista extiende la plantilla base 'app.blade.php', lo que permite reutilizar la estructura HTML común a todas las páginas de la aplicación. --}}
{{-- El @section('title', 'Menu') establece el título de la página como 'Menu', que se mostrará en la pestaña del navegador y en la barra de título. --}}
{{-- El @section('content') define el contenido principal de la página, que se insertará en la sección correspondiente de la plantilla base. --}}
@extends('layouts.app')

@section('title', 'Menu')

@section('content')
    <h1>Menú</h1>

    {{-- El foreach recorre la lista de categorías --}}
    @foreach($categorias as $categoria)
                {{-- Se muestra el nombre de la categoría --}}
                <h2>{{ $categoria->nombre }}</h2>
                <ul>
                    {{-- El forelse recorre la lista de productos asociados a la categoría --}}
                    @forelse($categoria->productos as $producto)
                        {{-- Se muestra el nombre y precio del producto --}}
                        <li class="producto">
                            <span class="producto-info">
                                {{-- Miniatura del producto (solo si tiene foto) --}}
                                @if ($producto->imagen_url)
                                    <img src="{{ $producto->imagen_url }}" alt="{{ $producto->nombre }}" class="producto-miniatura" loading="lazy">
                                @else
                                    <span class="producto-miniatura producto-miniatura-vacia" aria-hidden="true"></span>
                                @endif
                                <span>{{ $producto->nombre }}</span>
                            </span>
                            <span class="precio">${{ number_format($producto->precio, 2) }}</span>
                        </li>
                    
                    {{-- El empty se ejecuta si no hay productos asociados a la categoría --}}
                    @empty
                    {{-- Se muestra un mensaje indicando que no hay productos disponibles --}}
                        <li>Proximamente</li>
                    {{-- El endforelse cierra el bucle forelse --}}
                    @endforelse
                </ul>
        {{-- El endforeach cierra el bucle foreach --}}
        @endforeach
        
        {{-- El @endsection cierra la sección de contenido principal definida anteriormente, 
        indicando que todo el contenido entre @section('content') y @endsection 
        se insertará en la sección correspondiente de la plantilla base 'app.blade.php'. --}}
@endsection
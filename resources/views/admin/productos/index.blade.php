{{-- Listado de productos del panel --}}
@extends('layouts.admin')

@section('title', 'Productos')

@section('content')
    <section class="seccion productos-admin">
        <div class="encabezado">
            <h1>Productos</h1>
            <a href="{{ route('admin.productos.create') }}" class="boton boton-solido">+ Nuevo producto</a>
        </div>

        @if ($productos->isEmpty())
            <p>Todavía no hay productos.</p>
        @else
            <div class="tabla-contenedor">
                <table class="tabla">
                    <thead>
                        <tr>
                            <th>Imagen</th>
                            <th>Nombre</th>
                            <th>Categoría</th>
                            <th>Precio</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($productos as $producto)
                            <tr>
                                <td>
                                    {{-- La imagen vive en storage/app/public y se ve gracias al enlace public/storage --}}
                                    @if ($producto->imagen_url)
                                        <img src="{{ $producto->imagen_url }}" alt="{{ $producto->nombre }}" class="miniatura">
                                    @else
                                        <span class="miniatura miniatura-inicial" role="img" aria-label="Sin foto">{{ mb_strtoupper(mb_substr(trim($producto->nombre), 0, 1)) }}</span>
                                    @endif
                                </td>
                                <td>{{ $producto->nombre }}</td>
                                <td>{{ $producto->categoria->nombre }}</td>
                                <td>${{ number_format($producto->precio, 2) }}</td>
                                <td>
                                    @if ($producto->disponible)
                                        <span class="etiqueta etiqueta-ok">Disponible</span>
                                    @else
                                        <span class="etiqueta etiqueta-off">No disponible</span>
                                    @endif
                                    @if ($producto->destacado)
                                        <span class="etiqueta etiqueta-destacado">Destacado</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="acciones-tabla">
                                        <a href="{{ route('admin.productos.edit', $producto) }}" class="boton boton-chico boton-editar">Editar</a>

                                        {{-- Eliminar es un formulario con @method('DELETE'), nunca un enlace --}}
                                        <form action="{{ route('admin.productos.destroy', $producto) }}" method="POST"
                                              data-confirm="¿Eliminar «{{ $producto->nombre }}»? No se puede deshacer.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="boton boton-chico boton-eliminar">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $productos->links() }}
        @endif
    </section>
@endsection

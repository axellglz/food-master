{{-- Listado de categorías del panel --}}
@extends('layouts.admin')

@section('title', 'Categorías')

@section('content')
    <div class="encabezado">
        <h1>Categorías</h1>
        <a href="{{ route('admin.categorias.create') }}" class="boton boton-solido">+ Nueva categoría</a>
    </div>

    @if ($categorias->isEmpty())
        <p>Todavía no hay categorías.</p>
    @else
        <div class="tabla-contenedor">
            <table class="tabla">
                <thead>
                    <tr>
                        <th>Posición</th>
                        <th>Nombre</th>
                        <th>Slug</th>
                        <th>Productos</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categorias as $categoria)
                        <tr>
                            <td>{{ $categoria->posicion }}</td>
                            <td>{{ $categoria->nombre }}</td>
                            <td><code>{{ $categoria->slug }}</code></td>
                            {{-- productos_count viene de withCount('productos') en el controlador --}}
                            <td>{{ $categoria->productos_count }}</td>
                            <td>
                                <div class="acciones-tabla">
                                    <a href="{{ route('admin.categorias.edit', $categoria) }}" class="boton boton-chico">Editar</a>

                                    {{-- Con productos no se puede borrar: el botón se desactiva y el controlador también lo impide --}}
                                    <form action="{{ route('admin.categorias.destroy', $categoria) }}" method="POST"
                                          onsubmit="return confirm('¿Eliminar la categoría «{{ addslashes($categoria->nombre) }}»?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="boton boton-chico boton-peligro"
                                                @disabled($categoria->productos_count > 0)
                                                @if ($categoria->productos_count > 0) title="Tiene productos: muévelos o elimínalos primero" @endif>
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection

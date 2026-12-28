{{-- Formulario para editar una categoría; lo valida CategoriaRequest --}}
@extends('layouts.admin')

@section('title', 'Editar ' . $categoria->nombre)

@section('content')
    <div class="producto-form categoria-form">
        <a href="{{ route('admin.categorias.index') }}" class="enlace-volver">&larr; Volver a categorías</a>
        <h1>Editar categoría</h1>

        <form action="{{ route('admin.categorias.update', $categoria) }}" method="POST" class="formulario" novalidate>
            @csrf
            @method('PUT')

            @include('admin.categorias._form')

            <button type="submit" class="boton boton-solido">Guardar cambios</button>
        </form>
    </div>
@endsection

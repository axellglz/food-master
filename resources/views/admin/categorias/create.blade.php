{{-- Formulario para crear una categoría; lo valida CategoriaRequest --}}
@extends('layouts.admin')

@section('title', 'Nueva categoría')

@section('content')
    <p><a href="{{ route('admin.categorias.index') }}">&larr; Volver a categorías</a></p>
    <h1>Nueva categoría</h1>

    <form action="{{ route('admin.categorias.store') }}" method="POST" class="formulario" novalidate>
        @csrf

        @include('admin.categorias._form', ['categoria' => null])

        <button type="submit" class="boton boton-solido">Guardar categoría</button>
    </form>
@endsection

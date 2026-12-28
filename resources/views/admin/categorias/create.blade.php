{{-- Formulario para crear una categoría; lo valida CategoriaRequest --}}
@extends('layouts.admin')

@section('title', 'Nueva categoría')

@section('content')
    <div class="producto-form categoria-form">
        <a href="{{ route('admin.categorias.index') }}" class="enlace-volver">&larr; Volver a categorías</a>
        <h1>Nueva categoría</h1>

        <form action="{{ route('admin.categorias.store') }}" method="POST" class="formulario" novalidate>
            @csrf

            @include('admin.categorias._form', ['categoria' => null])

            <button type="submit" class="boton boton-solido">Guardar categoría</button>
        </form>
    </div>
@endsection

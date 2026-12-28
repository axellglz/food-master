{{-- Formulario para editar un producto; lo valida UpdateProductoRequest --}}
@extends('layouts.admin')

@section('title', 'Editar ' . $producto->nombre)

@section('content')
    <section class="seccion producto-form">
        <a href="{{ route('admin.productos.index') }}" class="enlace-volver">&larr; Volver a productos</a>
        <h1>Editar producto</h1>

        <form action="{{ route('admin.productos.update', $producto) }}" method="POST" enctype="multipart/form-data" class="formulario" novalidate>
            @csrf
            {{-- Los formularios HTML solo saben GET y POST; @method('PUT') le dice a Laravel que es una actualización --}}
            @method('PUT')

            @include('admin.productos._form')

            <button type="submit" class="boton boton-solido">Guardar cambios</button>
        </form>
    </section>
@endsection

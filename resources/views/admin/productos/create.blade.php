{{-- Formulario para crear un producto; lo valida StoreProductoRequest --}}
@extends('layouts.admin')

@section('title', 'Nuevo producto')

@section('content')
    <section class="seccion">
        <p><a href="{{ route('admin.productos.index') }}">&larr; Volver a productos</a></p>
        <h1>Nuevo producto</h1>

        {{-- enctype="multipart/form-data" es OBLIGATORIO para poder subir archivos; sin él, la imagen no llega --}}
        <form action="{{ route('admin.productos.store') }}" method="POST" enctype="multipart/form-data" class="formulario" novalidate>
            @csrf

            @include('admin.productos._form', ['producto' => null])

            <button type="submit" class="boton boton-solido">Guardar producto</button>
        </form>
    </section>
@endsection

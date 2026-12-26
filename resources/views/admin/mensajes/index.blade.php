{{-- Listado de mensajes de contacto --}}
@extends('layouts.app')

@section('title', 'Mensajes')

@section('content')
    <section class="seccion">
        <p><a href="{{ route('admin.dashboard') }}">&larr; Volver al panel</a></p>
        <h1>Mensajes</h1>

        @if (session('exito'))
            <div class="alerta-exito">{{ session('exito') }}</div>
        @endif

        @if ($mensajes->isEmpty())
            <p>Todavía no hay mensajes.</p>
        @else
            <div class="tabla-contenedor">
                <table class="tabla">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Fecha</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($mensajes as $mensaje)
                            {{-- @class agrega 'no-leido' solo cuando el mensaje no se ha leído --}}
                            <tr @class(['no-leido' => ! $mensaje->leido])>
                                <td>{{ $mensaje->nombre }}</td>
                                <td>{{ $mensaje->email }}</td>
                                <td>{{ $mensaje->created_at->format('d/m/Y H:i') }}</td>
                                <td><a href="{{ route('admin.mensajes.show', $mensaje) }}">Ver</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Enlaces de paginación (anterior, 1, 2, 3, siguiente) --}}
            {{ $mensajes->links() }}
        @endif
    </section>
@endsection

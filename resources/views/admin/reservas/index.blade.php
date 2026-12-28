{{-- Listado de reservas del panel --}}
@extends('layouts.admin')

@section('title', 'Reservas')

@section('content')
<div class="productos-admin reservas-admin">
    <div class="encabezado">
        <h1>Reservas</h1>

        {{-- Borra de golpe todas las canceladas --}}
        @if ($canceladas > 0)
            <form action="{{ route('admin.reservas.canceladas.destroy') }}" method="POST"
                  data-confirm="¿Eliminar las {{ $canceladas }} reservas canceladas? No se puede deshacer.">
                @csrf
                @method('DELETE')
                <button type="submit" class="boton boton-peligro">Eliminar canceladas ({{ $canceladas }})</button>
            </form>
        @endif
    </div>

    {{-- Filtros: es un formulario GET, así los filtros quedan en la URL y se pueden compartir o recargar --}}
    <form action="{{ route('admin.reservas.index') }}" method="GET" class="filtros">
        <div class="campo">
            <label for="fecha">Fecha</label>
            <input type="date" id="fecha" name="fecha" value="{{ $fecha }}">
        </div>
        <div class="campo">
            <label for="estado">Estado</label>
            <select id="estado" name="estado">
                <option value="">Todos</option>
                @foreach ($estados as $opcion)
                    <option value="{{ $opcion->value }}" @selected($estado === $opcion)>{{ $opcion->etiqueta() }}</option>
                @endforeach
            </select>
        </div>
        <label class="casilla">
            <input type="checkbox" name="pasadas" value="1" @checked($pasadas)>
            Incluir pasadas
        </label>
        <button type="submit" class="boton boton-solido">Filtrar</button>
        @if ($fecha || $estado || $pasadas)
            <a href="{{ route('admin.reservas.index') }}" class="filtros-quitar">Quitar filtros</a>
        @endif
    </form>

    {{-- Ocupación por hora: solo cuando se filtra un día --}}
    @if ($ocupacion !== null)
        <h2>Ocupación del {{ \Illuminate\Support\Carbon::parse($fecha)->translatedFormat('l j \d\e F') }}</h2>
        @if ($ocupacion === [])
            <p>Ese día el restaurante está cerrado.</p>
        @else
            <div class="ocupacion">
                @foreach ($ocupacion as $turno)
                    @php($porcentaje = min(100, round($turno['personas'] / $cupo * 100)))
                    <div class="ocupacion-fila">
                        <span class="ocupacion-hora">{{ $turno['hora'] }}</span>
                        <span class="ocupacion-barra">
                            <span @class(['ocupacion-relleno', 'lleno' => $turno['personas'] >= $cupo]) style="width: {{ $porcentaje }}%"></span>
                        </span>
                        <span class="ocupacion-numero">{{ $turno['personas'] }} / {{ $cupo }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    @endif

    @if ($reservas->isEmpty())
        <p>No hay reservas con esos filtros.</p>
    @else
        <div class="tabla-contenedor">
            <table class="tabla">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Nombre</th>
                        <th>Personas</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reservas as $reserva)
                        <tr @class(['fila-cancelada' => $reserva->estado === \App\Enums\EstadoReserva::Cancelada])>
                            <td>{{ $reserva->fecha->format('d/m/Y') }}</td>
                            <td>{{ $reserva->hora }}</td>
                            <td><a href="{{ route('admin.reservas.show', $reserva) }}" class="reserva-nombre">{{ $reserva->nombre }}</a></td>
                            <td>{{ $reserva->personas }}</td>
                            <td><span class="etiqueta {{ $reserva->estado->clase() }}">{{ $reserva->estado->etiqueta() }}</span></td>
                            <td>
                                <div class="acciones-tabla">
                                    <a href="{{ route('admin.reservas.show', $reserva) }}" class="boton boton-chico boton-ver">Ver</a>
                                    @include('admin.reservas._acciones')
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $reservas->links() }}
    @endif
</div>
@endsection

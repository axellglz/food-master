{{-- Formulario público de reservas --}}
@extends('layouts.app')

@section('title', 'Reservar mesa')

@section('content')
    <section class="seccion">
        <div class="reserva-tarjeta">
            <div class="reserva-panel">
                <h1>Reserva tu mesa</h1>
                <p>Elige el día, la hora y cuántas personas vienen. Nosotros preparamos todo lo demás.</p>

                <ul class="reserva-puntos">
                    <li>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8 12.5 2.7 2.7L16 9.5"/></svg>
                        <span>Confirmación inmediata</span>
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0M16 4.8a3.5 3.5 0 0 1 0 6.4M18 14.2a6.5 6.5 0 0 1 3.5 5.8"/></svg>
                        <span>Cupo hasta {{ $cupo }} personas por horario</span>
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20.5S3.5 15.4 3.5 9.3A4.8 4.8 0 0 1 12 6.4a4.8 4.8 0 0 1 8.5 2.9c0 6.1-8.5 11.2-8.5 11.2Z"/></svg>
                        <span>Atención personalizada</span>
                    </li>
                </ul>
            </div>

            <div class="reserva-contenido">
                @if (session('exito'))
                    <div class="alerta-exito" role="status">{{ session('exito') }}</div>
                @endif

                <form action="{{ route('reservas.store') }}" method="POST" class="formulario reserva-formulario" id="form-reserva" novalidate>
                    @csrf

                    <fieldset class="reserva-grupo">
                        <legend>Detalles de la visita</legend>

                        <div class="campos-fila">
                            <div class="campo">
                                <label for="fecha">Fecha *</label>
                                {{-- min y max limitan el calendario del navegador; el servidor vuelve a validarlo --}}
                                <input type="date" id="fecha" name="fecha" value="{{ old('fecha', $fecha) }}"
                                       min="{{ $fechaMinima }}" max="{{ $fechaMaxima }}" required>
                                @error('fecha')
                                    <span class="error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="campo">
                                <label for="personas">Personas *</label>
                                <select id="personas" name="personas" required>
                                    @for ($i = 1; $i <= $maxPersonas; $i++)
                                        <option value="{{ $i }}" @selected(old('personas', 2) == $i)>{{ $i }} {{ $i === 1 ? 'persona' : 'personas' }}</option>
                                    @endfor
                                </select>
                                @error('personas')
                                    <span class="error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="campo">
                            <label for="hora">Hora *</label>
                            {{-- Las opciones se generan aquí para la fecha inicial; el script de abajo las actualiza al cambiar la fecha --}}
                            <select id="hora" name="hora" required data-url="{{ route('reservas.disponibilidad') }}" data-anterior="{{ old('hora') }}">
                                @if ($cerrado)
                                    <option value="">Ese día estamos cerrados</option>
                                @elseif ($horas === [])
                                    <option value="">No quedan horarios para esta fecha</option>
                                @else
                                    <option value="">Elige una hora</option>
                                    @foreach ($horas as $turno)
                                        <option value="{{ $turno['hora'] }}" data-lugares="{{ $turno['lugares'] }}"
                                                @selected(old('hora') === $turno['hora'])
                                                @disabled($turno['lugares'] < old('personas', 2))>
                                            {{ $turno['hora'] }} — {{ $turno['lugares'] > 0 ? $turno['lugares'] . ' lugares' : 'lleno' }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                            <span class="ayuda" id="hora-ayuda">Los horarios sin lugares suficientes para tu grupo aparecen desactivados.</span>
                            @error('hora')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>
                    </fieldset>

                    <fieldset class="reserva-grupo">
                        <legend>Tus datos</legend>

                        <div class="campo">
                            <label for="nombre">Nombre *</label>
                            <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" maxlength="100" required autocomplete="name">
                            @error('nombre')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="campos-fila">
                            <div class="campo">
                                <label for="email">Correo electrónico *</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" maxlength="150" required autocomplete="email">
                                @error('email')
                                    <span class="error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="campo">
                                <label for="telefono">Teléfono *</label>
                                <input type="tel" id="telefono" name="telefono" value="{{ old('telefono') }}" maxlength="20" required autocomplete="tel">
                                @error('telefono')
                                    <span class="error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="campo">
                            <label for="comentarios">Comentarios (opcional)</label>
                            <textarea id="comentarios" name="comentarios" rows="3" maxlength="500" placeholder="Cumpleaños, silla para bebé, alergias...">{{ old('comentarios') }}</textarea>
                            @error('comentarios')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>
                    </fieldset>

                    <button type="submit" class="boton boton-solido reserva-boton">Reservar</button>
                </form>
            </div>
        </div>
    </section>

    <script>
        // Al cambiar la fecha se piden al servidor los horarios y lugares libres de ese día (JSON),
        // y al cambiar el número de personas se desactivan los horarios donde ya no caben.
        (() => {
            const fecha = document.getElementById('fecha');
            const personas = document.getElementById('personas');
            const hora = document.getElementById('hora');

            const opcion = (valor, texto, extra = {}) => Object.assign(document.createElement('option'), { value: valor, textContent: texto, ...extra });

            const marcarSinCupo = () => {
                const n = Number(personas.value);
                for (const op of hora.options) {
                    if (op.dataset.lugares === undefined) continue;
                    op.disabled = Number(op.dataset.lugares) < n;
                    if (op.disabled && op.selected) hora.value = '';
                }
            };

            const cargarHoras = async () => {
                if (!fecha.value) return;
                const anterior = hora.value || hora.dataset.anterior;
                hora.replaceChildren(opcion('', 'Cargando horarios...'));

                try {
                    const respuesta = await fetch(`${hora.dataset.url}?fecha=${encodeURIComponent(fecha.value)}`, { headers: { Accept: 'application/json' } });
                    if (!respuesta.ok) throw new Error();
                    const datos = await respuesta.json();

                    if (datos.cerrado) {
                        hora.replaceChildren(opcion('', 'Ese día estamos cerrados'));
                    } else if (datos.horas.length === 0) {
                        hora.replaceChildren(opcion('', 'No quedan horarios para esta fecha'));
                    } else {
                        hora.replaceChildren(opcion('', 'Elige una hora'));
                        for (const t of datos.horas) {
                            const op = opcion(t.hora, `${t.hora} — ${t.lugares > 0 ? t.lugares + ' lugares' : 'lleno'}`);
                            op.dataset.lugares = t.lugares;
                            op.selected = t.hora === anterior;
                            hora.append(op);
                        }
                        marcarSinCupo();
                    }
                } catch {
                    hora.replaceChildren(opcion('', 'No se pudieron cargar los horarios. Recarga la página.'));
                }
                hora.dataset.anterior = '';
            };

            fecha.addEventListener('change', cargarHoras);
            personas.addEventListener('change', marcarSinCupo);
        })();
    </script>
@endsection

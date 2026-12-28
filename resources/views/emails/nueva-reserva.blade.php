<x-mail::message>
# Nueva reserva

Recibiste una reserva desde el sitio.

---

**Nombre:** {{ $reserva->nombre }}

**Email:** {{ $reserva->email }}

**Teléfono:** {{ $reserva->telefono }}

**Fecha:** {{ $reserva->fecha->format('d/m/Y') }}

**Hora:** {{ $reserva->hora }}

**Personas:** {{ $reserva->personas }}

@if ($reserva->comentarios)
**Comentarios:** {{ $reserva->comentarios }}
@endif

---

Para contestarle al cliente, solo pulsa **Responder** en tu correo.

Saludos,<br>
{{ config('app.name') }}
</x-mail::message>

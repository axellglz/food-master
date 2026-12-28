<x-mail::message>
# Nueva reserva

Recibiste una reserva desde el sitio.

---

**Nombre:** {{ $reserva->nombre }}

**Teléfono:** {{ $reserva->telefono }}

**Fecha:** {{ $reserva->fecha->format('d/m/Y') }}

**Hora:** {{ $reserva->hora }}

**Personas:** {{ $reserva->personas }}

---

Para contestarle al cliente, solo pulsa **Responder** en tu correo.

Saludos,<br>
{{ config('app.name') }}
</x-mail::message>

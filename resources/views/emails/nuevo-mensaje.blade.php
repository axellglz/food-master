<x-mail::message>
# Nuevo mensaje de contacto

Recibiste un mensaje desde el formulario de contacto del sitio.

---

**Nombre:** {{ $mensaje->nombre }}

**Email:** {{ $mensaje->email }}

@if ($mensaje->telefono)
**Teléfono:** {{ $mensaje->telefono }}
@endif

---

**Mensaje:**

{{ $mensaje->mensaje }}

---

Para contestarle, solo pulsa **Responder** en tu correo.

Saludos,<br>
{{ config('app.name') }}
</x-mail::message>

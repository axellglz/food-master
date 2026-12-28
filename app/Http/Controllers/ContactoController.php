<?php

namespace App\Http\Controllers;

use App\Models\Mensaje;
use Illuminate\Http\Request;
use App\Mail\NuevoMensajeContacto;
use Illuminate\Support\Facades\Mail;

# Controlador del formulario de contacto
class ContactoController extends Controller
{
    # Muestra el formulario de contacto
    public function create()
    {
        return view('contacto');
    }

    # Valida los datos del formulario, guarda el mensaje y regresa al formulario con un aviso de éxito
    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre'   => 'required|string|max:100',
            'email'    => 'required|email',
            'telefono' => 'nullable|string|max:20',
            'mensaje'  => 'required|string|min:10|max:2000',
        ]);

        $mensaje = Mensaje::create($datos);

        Mail::to(config('services.contacto.email'))->send(new NuevoMensajeContacto($mensaje));

        return redirect()->route('contacto')
            ->with('exito', '¡Gracias! Te responderemos pronto.');
    }
}

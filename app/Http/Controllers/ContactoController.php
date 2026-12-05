<?php

namespace App\Http\Controllers;

use App\Models\Mensaje;
use Illuminate\Http\Request;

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

        Mensaje::create($datos);

        return redirect()->route('contacto')
            ->with('exito', '¡Gracias! Te responderemos pronto.');
    }
}

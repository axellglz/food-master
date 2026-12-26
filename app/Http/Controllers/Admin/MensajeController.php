<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mensaje;

class MensajeController extends Controller
{
    # Lista los mensajes, los más recientes primero, de 15 en 15
    public function index()
    {
        # paginate() (en lugar de all()) devuelve un paginador, que es lo que permite usar $mensajes->links() en la vista
        $mensajes = Mensaje::latest()->paginate(15);
        return view('admin.mensajes.index', compact('mensajes'));
    }

    # Muestra un mensaje y lo marca como leído
    public function show(Mensaje $mensaje)
    {
        $mensaje->update(['leido' => true]);
        return view('admin.mensajes.show', compact('mensaje'));
    }

    # Borra el mensaje y regresa al listado con un aviso
    public function destroy(Mensaje $mensaje)
    {
        $mensaje->delete();

        return redirect()->route('admin.mensajes.index')
            ->with('exito', 'Mensaje eliminado.');
    }
}

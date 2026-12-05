<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mensaje extends Model
{
    # En $fillable se definen los campos que se pueden asignar masivamente (mass assignment)
    # al crear o actualizar un registro de la tabla mensajes.
    # Esto ayuda a proteger contra la asignación masiva no deseada de campos que no deberían ser modificados directamente por el usuario.
    protected $fillable = ['nombre', 'email', 'telefono', 'mensaje', 'leido'];
}

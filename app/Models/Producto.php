<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    # En $Fillable se definen los campos que se pueden asignar masivamente (mass assignment) 
    # al crear o actualizar un registro de la tabla productos. 
    # Esto ayuda a proteger contra la asignación masiva no deseada de campos que no deberían ser modificados directamente por el usuario.
    protected $fillable = ['categoria_id', 'nombre', 'descripcion', 'precio', 'imagen', 'disponible', 'destacado'];

    public function categoria()
    {
        # La función categoria() define una relación de muchos a uno (many-to-one) entre el producto y la categoría.
        # Esto significa que cada producto pertenece a una categoría específica.
        return $this->belongsTo(Categoria::class);
    }
}

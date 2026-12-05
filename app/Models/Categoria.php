<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    # En $Fillable se definen los campos que se pueden asignar masivamente (mass assignment) 
    # al crear o actualizar un registro de la tabla categorias. 
# Esto ayuda a proteger contra la asignación masiva no deseada de campos que no deberían ser modificados directamente por el usuario.
    protected $fillable = ['nombre', 'slug', 'posicion'];

    public function productos()
    {
        # La función productos() define una relación de uno a muchos (one-to-many) entre la categoría y los productos.
        # Esto significa que una categoría puede tener muchos productos asociados a ella.
        return $this->hasMany(Producto::class);
    }
}
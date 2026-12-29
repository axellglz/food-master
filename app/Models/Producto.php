<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Producto extends Model
{
    # En $Fillable se definen los campos que se pueden asignar masivamente (mass assignment) 
    # al crear o actualizar un registro de la tabla productos. 
    # Esto ayuda a proteger contra la asignación masiva no deseada de campos que no deberían ser modificados directamente por el usuario.
    protected $fillable = ['categoria_id', 'nombre', 'descripcion', 'ingredientes', 'precio', 'imagen', 'disponible', 'destacado'];

    # 'array' convierte el JSON de la base en un arreglo de PHP al leer, y al revés al guardar
    protected function casts(): array
    {
        return [
            'ingredientes' => 'array',
            'disponible'   => 'boolean',
            'destacado'    => 'boolean',
        ];
    }

    # Accesor: $producto->imagen_url devuelve la URL pública de la foto, o null si no tiene.
    # Así las vistas no repiten asset('storage/' . ...) en todos lados.
    protected function imagenUrl(): Attribute
    {
        return Attribute::get(fn () => $this->imagen ? Storage::disk('public')->url($this->imagen) : null);
    }

    public function categoria()
    {
        # La función categoria() define una relación de muchos a uno (many-to-one) entre el producto y la categoría.
        # Esto significa que cada producto pertenece a una categoría específica.
        return $this->belongsTo(Categoria::class);
    }

    public function scopeDestacados($query)
    {
        # La función scopeDestacados() es un "scope" de Eloquent que permite filtrar los productos que están marcados como destacados.
        # Esto facilita la obtención de productos destacados en consultas posteriores.
        return $query->where('destacado', true)->where('disponible', true);
    }
}

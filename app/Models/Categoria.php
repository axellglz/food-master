<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Categoria extends Model
{
    # En $fillable se definen los campos que se pueden asignar masivamente (mass assignment)
    # al crear o actualizar un registro de la tabla categorias.
    # El slug NO está aquí a propósito: siempre se genera solo a partir del nombre.
    protected $fillable = ['nombre', 'posicion'];

    # booted() se ejecuta una vez al cargar el modelo; aquí se registra un "evento" de Eloquent
    protected static function booted(): void
    {
        # 'saving' corre justo antes de cada create() o update().
        # Si el nombre cambió (o no hay slug), se genera uno nuevo: "Bebidas Calientes" -> "bebidas-calientes"
        static::saving(function (Categoria $categoria) {
            if ($categoria->isDirty('nombre') || blank($categoria->slug)) {
                $categoria->slug = static::slugUnico($categoria->nombre, $categoria->id);
            }
        });
    }

    # Genera un slug que no exista ya en la tabla; si se repite, agrega -2, -3, ...
    # $ignorarId evita que la categoría choque consigo misma al editarla
    public static function slugUnico(string $nombre, ?int $ignorarId = null): string
    {
        $base = Str::slug($nombre) ?: 'categoria';
        $slug = $base;
        $n = 2;

        while (static::where('slug', $slug)->when($ignorarId, fn ($q) => $q->whereKeyNot($ignorarId))->exists()) {
            $slug = "{$base}-{$n}";
            $n++;
        }

        return $slug;
    }

    public function productos()
    {
        # La función productos() define una relación de uno a muchos (one-to-many) entre la categoría y los productos.
        # Esto significa que una categoría puede tener muchos productos asociados a ella.
        return $this->hasMany(Producto::class);
    }
}

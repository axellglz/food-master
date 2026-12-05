<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Categoria;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        # Se crean las categorías y sus productos asociados utilizando el método create() y createMany() de Eloquent.
        # Esto permite insertar registros en la base de datos de manera sencilla y eficiente, aprovechando las relaciones definidas entre las tablas.
        # Cada categoría se crea con un nombre, un slug único y una posición, y luego se asocian varios productos a cada categoría utilizando la relación definida en el modelo Categoria.

# ------------- Categoría Bebidas calientes ------------------------------------------------ #
        $calientes = Categoria::create([
            'nombre' => 'Bebidas calientes',
            'slug' => 'bebidas-calientes',
            'posicion' => 1,
        ]);

# ------------- Productos de la categoría Bebidas calientes ---------------------------------- #
        $calientes->productos()->createMany([
            ['nombre' => 'Americano', 'descripcion' => 'Café de grano recién molido', 'precio' => 40],
            ['nombre' => 'Latte', 'descripcion' => 'Espresso con leche vaporizada', 'precio' => 55],
        ]);
# -------------------------------------------------------------------------------------------- #

# ------------ Categoría Bebidas frías ---------------------------------------------------- #
        $frias = Categoria::create([
            'nombre' => 'Bebidas frías',
            'slug' => 'bebidas-frias',
            'posicion' => 2,
        ]);

# ------------- Productos de la categoría Bebidas frías -------------------------------------- #
        $frias->productos()->createMany([
            ['nombre' => 'Limonada', 'descripcion' => 'Refrescante limonada casera', 'precio' => 30],
            ['nombre' => 'Té helado', 'descripcion' => 'Té negro con hielo y limón', 'precio' => 35],
        ]);

# ---------------------------------------------------------------------------------------------------------#

# ----------- Categoría Postres --------------------------------------------- #
        $postres = Categoria::create([
            'nombre' => 'Postres',
            'slug' => 'postres',
            'posicion' => 3,
        ]);

# ---------- Productos de la categoría Postres --------------------------------------------- #
        $postres->productos()->createMany([
            ['nombre' => 'Pastel de chocolate', 'descripcion' => 'Delicioso pastel de chocolate con glaseado', 'precio' => 45, 'destacado' => true], # Se añade destacado para este producto
            ['nombre' => 'Helado', 'descripcion' => 'Helado de vainilla con frutas', 'precio' => 35],
        ]);
# -----------------------------------------------------------------------------------------------------------------------------------#

# --------- Categoría Desayunos -------------------------------------------------------------------------------------------------------- #
        $Desayunos = Categoria::create([
            'nombre' => 'Desayunos',
            'slug' => 'desayunos',
            'posicion' => 4,
        ]);

# ----------- Productos de la categoría Desayunos --------------------------------------------- #
        $Desayunos->productos()->createMany([
            ['nombre' => 'Ensalada de frutas', 'descripcion' => 'Mezcla de frutas frescas con yogur', 'precio' => 40, 'destacado' => true], # Se añade destacado para este producto
            ['nombre' => 'Tostadas con aguacate', 'descripcion' => 'Tostadas de pan integral con aguacate y tomate', 'precio' => 50, 'destacado' => true],
        ]);
# -----------------------------------------------------------------------------------------------------------------------------------#
    }
}

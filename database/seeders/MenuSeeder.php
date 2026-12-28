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

# ------------- Categoría Hamburguesas ------------------------------------------------ #
        $Hamburguesa = Categoria::create([
            'nombre' => 'Hamburguesas',
            'slug' => 'hamburguesas',
            'posicion' => 1,
        ]);

# ------------- Productos de la categoría Hamburguesas ---------------------------------- #
        $Hamburguesa->productos()->createMany([
            ['nombre' => 'Hawuaiana', 'descripcion' => 'Piña, Carne Ribay, tocino, champiñones, BQQ, Mayonesa', 'ingredientes' => ['Carne de res', 'Piña', 'Tocino', 'Champiñones', 'Salsa BBQ', 'Mayonesa'], 'precio' => 40],
            ['nombre' => 'Mexicana', 'descripcion' => 'Carne ranchera molida, jalapeño, mayonesa, catshup, tocino', 'ingredientes' => ['Carne molida', 'Jalapeño', 'Tocino', 'Mayonesa', 'Cátsup'], 'precio' => 55],
        ]);
# -------------------------------------------------------------------------------------------- #

# ------------ Categoría Pizzas ---------------------------------------------------- #
        $pizzas = Categoria::create([
            'nombre' => 'Pizzas',
            'slug' => 'pizzas',
            'posicion' => 2,
        ]);

# ------------- Productos de la categoría Pizzas -------------------------------------- #
        $pizzas->productos()->createMany([
            ['nombre' => 'Pepperoni', 'descripcion' => 'Mozzarella, pepperoni, albahaca', 'ingredientes' => ['Mozzarella', 'Pepperoni', 'Salsa de tomate', 'Albahaca'], 'precio' => 120],
            ['nombre' => 'Hawaiana', 'descripcion' => 'Piña, jamón, mozzarella', 'ingredientes' => ['Mozzarella', 'Jamón', 'Piña', 'Salsa de tomate'], 'precio' => 110],
        ]);

# ---------------------------------------------------------------------------------------------------------#

# ----------- Categoría Pastas --------------------------------------------- #
        $pastas = Categoria::create([
            'nombre' => 'Pastas',
            'slug' => 'pastas',
            'posicion' => 3,
        ]);

# ---------- Productos de la categoría Pastas --------------------------------------------- #
        $pastas->productos()->createMany([
            ['nombre' => 'Spaghetti Bolognese', 'descripcion' => 'Espagueti con salsa de carne', 'ingredientes' => ['Espagueti', 'Carne molida', 'Salsa de tomate', 'Parmesano'], 'precio' => 80],
            ['nombre' => 'Fettuccine Alfredo', 'descripcion' => 'Fettuccine con salsa Alfredo', 'ingredientes' => ['Fettuccine', 'Crema', 'Mantequilla', 'Parmesano'], 'precio' => 90],
        ]);
# -----------------------------------------------------------------------------------------------------------------------------------#

# --------- Categoría Ensaladas -------------------------------------------------------------------------------------------------------- #
        $Ensaladas = Categoria::create([
            'nombre' => 'Ensaladas',
            'slug' => 'ensaladas',
            'posicion' => 4,
        ]);

# ----------- Productos de la categoría Ensaladas --------------------------------------------- #
        $Ensaladas->productos()->createMany([
            ['nombre' => 'Ensalada de frutas', 'descripcion' => 'Mezcla de frutas frescas con yogur', 'ingredientes' => ['Fresa', 'Plátano', 'Melón', 'Yogur', 'Granola'], 'precio' => 40, 'destacado' => true], # Se añade destacado para este producto
            ['nombre' => 'Tostadas con aguacate', 'descripcion' => 'Tostadas de pan integral con aguacate y tomate', 'ingredientes' => ['Pan integral', 'Aguacate', 'Tomate', 'Aceite de oliva'], 'precio' => 50, 'destacado' => true],
        ]);
# -----------------------------------------------------------------------------------------------------------------------------------#

# ---------- Categoría Cortes de carne -------------------------------------------------------------------------------------------------------- #
        $cortes = Categoria::create([
            'nombre' => 'Cortes de carne',
            'slug' => 'cortes-de-carne',
            'posicion' => 5,
        ]);
# -------- Productos de la categoría Cortes de carne --------------------------------------------- #
        $cortes->productos()->createMany([
            ['nombre' => 'Ribeye', 'descripcion' => 'Corte de carne de res jugoso y tierno', 'ingredientes' => ['Ribeye de res', 'Sal de grano', 'Pimienta', 'Mantequilla de hierbas'], 'precio' => 150, 'destacado' => true], # Se añade destacado para este producto
            ['nombre' => 'T-Bone', 'descripcion' => 'Corte de carne con hueso en forma de T', 'ingredientes' => ['T-Bone de res', 'Sal de grano', 'Pimienta', 'Ajo'], 'precio' => 180, 'destacado' => true],
        ]);

# ---------- Categoría Mariscos -------------------------------------------------------------------------------------------------------- #
        $mariscos = Categoria::create([
            'nombre' => 'Mariscos',
            'slug' => 'mariscos',
            'posicion' => 6,
        ]);
# -------- Productos de la categoría Mariscos --------------------------------------------- #
        $mariscos->productos()->createMany([
            ['nombre' => 'Camarones al ajillo', 'descripcion' => 'Camarones salteados con ajo y mantequilla', 'ingredientes' => ['Camarón', 'Ajo', 'Mantequilla', 'Chile de árbol', 'Perejil'], 'precio' => 120, 'destacado' => true], # Se añade destacado para este producto
            ['nombre' => 'Pulpo a la gallega', 'descripcion' => 'Pulpo cocido con pimentón y aceite de oliva', 'ingredientes' => ['Pulpo', 'Papa', 'Pimentón', 'Aceite de oliva'], 'precio' => 140, 'destacado' => true],
        ]);

# ---------- Categoría Bebidas -------------------------------------------------------------------------------------------------------- #
        $bebidas = Categoria::create([
            'nombre' => 'Bebidas',
            'slug' => 'bebidas',
            'posicion' => 7,
        ]);
# -------- Productos de la categoría Bebidas --------------------------------------------- #
        $bebidas->productos()->createMany([
            ['nombre' => 'Refresco de naranja', 'descripcion' => 'Refresco natural de naranja', 'ingredientes' => ['Naranja natural', 'Agua mineral'], 'precio' => 25, 'destacado' => true],
            ['nombre' => 'Té helado', 'descripcion' => 'Té frío con limón', 'ingredientes' => ['Té negro', 'Limón', 'Hielo'], 'precio' => 30, 'destacado' => true],
        ]);

# ---------- Categoría Postres -------------------------------------------------------------------------------------------------------- #
        $postres = Categoria::create([
            'nombre' => 'Postres',
            'slug' => 'postres',
            'posicion' => 8,
        ]);
# -------- Productos de la categoría Postres --------------------------------------------- #
        $postres->productos()->createMany([
            ['nombre' => 'Pastel de chocolate', 'descripcion' => 'Delicioso pastel de chocolate con glaseado', 'ingredientes' => ['Chocolate', 'Harina', 'Huevo', 'Mantequilla', 'Glaseado de cacao'], 'precio' => 45, 'destacado' => true],
        ]);
    }
}

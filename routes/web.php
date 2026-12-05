<?php

# Rutas web para la aplicación
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;

# Se añade la ruta de bienvenida, su función es mostrar la vista 'welcome' cuando se accede a la raíz del sitio web.
Route::get('/', function () {
    return view('welcome');
})->name('home');
# Se añade la ruta para el menú
Route::get('/menu', [MenuController::class, 'index'])->name('menu');

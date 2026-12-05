<?php

# Rutas web para la aplicación
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactoController;

# Ruta de inicio: el HomeController obtiene los productos destacados y muestra la vista 'home'.
Route::get('/', [HomeController::class, 'index'])->name('home');
# Se añade la ruta para el menú
Route::get('/menu', [MenuController::class, 'index'])->name('menu');
# Se añade la ruta para el contacto
Route::get('/contacto', [ContactoController::class, 'create'])->name('contacto');
Route::post('/contacto', [ContactoController::class, 'store'])->name('contacto.store');
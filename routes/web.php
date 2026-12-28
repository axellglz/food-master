<?php

# Rutas web para la aplicación
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MensajeController;
use App\Http\Controllers\Admin\ProductoController;
use App\Http\Controllers\Admin\CategoriaController;
use App\Http\Controllers\Admin\ReservaController as AdminReservaController;

# Ruta de inicio: el HomeController obtiene los productos destacados y muestra la vista 'home'.
Route::get('/', [HomeController::class, 'index'])->name('home');
# Se añade la ruta para el menú
Route::get('/menu', [MenuController::class, 'index'])->name('menu');
# Se añade la ruta para el contacto
Route::get('/contacto', [ContactoController::class, 'create'])->name('contacto');
Route::post('/contacto', [ContactoController::class, 'store'])->name('contacto.store');
# Reservas (público). throttle:10,1 = máximo 10 envíos por minuto por visitante, para frenar spam
Route::get('/reservar', [ReservaController::class, 'create'])->name('reservas.create');
Route::get('/reservar/disponibilidad', [ReservaController::class, 'disponibilidad'])->name('reservas.disponibilidad');
Route::post('/reservar', [ReservaController::class, 'store'])->middleware('throttle:10,1')->name('reservas.store');

# Rutas de administración
Route::prefix('admin')->name('admin.')->group(function () {
    # Ruta de inicio de sesión del administrador
    # Los nombres de método coinciden con los de LoginController (create, store, destroy)
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.submit');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    # Rutas protegidas: solo usuarios con sesión iniciada (guard 'web' por defecto)
    Route::middleware(['auth'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        # Mensajes de contacto: dentro del grupo 'auth' para que solo el admin pueda verlos o borrarlos
        Route::get('/mensajes', [MensajeController::class, 'index'])->name('mensajes.index');
        Route::get('/mensajes/{mensaje}', [MensajeController::class, 'show'])->name('mensajes.show');
        Route::delete('/mensajes/{mensaje}', [MensajeController::class, 'destroy'])->name('mensajes.destroy');

        # CRUD de productos (index, create, store, edit, update, destroy), también protegido por 'auth'
        Route::resource('productos', ProductoController::class)->except(['show']);

        # CRUD de categorías; el slug se genera solo en el modelo Categoria
        # parameters() hace que el parámetro se llame {categoria} (Laravel lo dejaría como {categorium})
        Route::resource('categorias', CategoriaController::class)
            ->except(['show'])
            ->parameters(['categorias' => 'categoria']);

        # Reservas. La ruta /canceladas va ANTES que /{reserva}, y whereNumber() asegura que
        # {reserva} solo acepte números, para que "canceladas" no se confunda con un id
        Route::get('/reservas', [AdminReservaController::class, 'index'])->name('reservas.index');
        Route::delete('/reservas/canceladas', [AdminReservaController::class, 'eliminarCanceladas'])->name('reservas.canceladas.destroy');
        Route::get('/reservas/{reserva}', [AdminReservaController::class, 'show'])->whereNumber('reserva')->name('reservas.show');
        Route::patch('/reservas/{reserva}/estado', [AdminReservaController::class, 'actualizarEstado'])->whereNumber('reserva')->name('reservas.estado');
        Route::delete('/reservas/{reserva}', [AdminReservaController::class, 'destroy'])->whereNumber('reserva')->name('reservas.destroy');
    });
});
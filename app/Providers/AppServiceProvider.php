<?php

namespace App\Providers;

use App\Enums\EstadoReserva;
use App\Models\Mensaje;
use App\Models\Reserva;
use App\Services\AgendaReservas;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        # En producción todos los enlaces, formularios y assets se generan con https://
        URL::forceHttps(config('app.force_https'));

        # La paginación por defecto usa clases de Tailwind (que no tenemos);
        # 'pagination::default' genera HTML simple que estilizamos en app.css
        Paginator::defaultView('pagination::default');
        Paginator::defaultSimpleView('pagination::simple-default');

        # View Composer: cada vez que se dibuja el layout del admin, se le pasa el número de mensajes sin leer
        # para la insignia del menú (así no hay que mandarlo desde cada controlador)
        View::composer('layouts.admin', function ($view) {
            $conSesion = auth()->check();

            $view->with([
                'mensajesSinLeer'    => $conSesion ? Mensaje::where('leido', false)->count() : 0,
                # Reservas por confirmar de hoy en adelante
                'reservasPendientes' => $conSesion
                    ? Reserva::where('estado', EstadoReserva::Pendiente)->whereDate('fecha', '>=', app(AgendaReservas::class)->hoy())->count()
                    : 0,
            ]);
        });
    }
}

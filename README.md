# 🍽️ Food Master


Sitio web para restaurante con menú dinámico, reservas en línea y panel de administración. Proyecto de portafolio desarrollado por [Tu nombre].

## Capturas
(aquí van tus imágenes, ver nota abajo)

## Funciones
- **Sitio público:** inicio con platillos destacados, menú por categorías, contacto y reservas.
- **Reservas** con validación de fechas y cupo máximo por horario.
- **Correos automáticos** al dueño por cada mensaje o reserva.
- **Panel de administración** con inicio de sesión, estadísticas, bandeja de mensajes, gestión de reservas y CRUD de productos (con fotos) y categorías.
- HTTPS forzado en producción y tests automatizados.

## Tecnologías
Laravel 12 · PHP 8.2 · PostgreSQL · Docker · Blade · CSS · Vite · Mailpit

## Instalación
1. `git clone https://github.com/axellglz/food-master.git`
2. `cd food-master`
3. `composer install` y `npm install`
4. Copia `.env.example` a `.env` y ejecuta `php artisan key:generate`
5. `docker compose up -d` (PostgreSQL y Mailpit)
6. `php artisan migrate --seed` y `php artisan storage:link`
7. `npm run dev` y, en otra terminal, `php artisan serve`

Sitio: http://127.0.0.1:8000 · Panel: /login · Correos de prueba: http://localhost:8025

**Usuario de prueba:** admin@foodmaster.test / admin123

## Autor
[Tu nombre] · [tu correo o LinkedIn] · ¿Quieres un sitio así para tu negocio? Contáctame.

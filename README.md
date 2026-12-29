# 🍽️ Food Master

**Demo en vivo:** https://food-master-production-xsrmo9.laravel.cloud

Sitio web para restaurante con menú dinámico, reservas en línea y panel de administración. Proyecto de portafolio desarrollado por Axell Yael Gonzalez Cortez.

## Capturas

### Sitio público

**Inicio**
![Página de inicio](docs/Inicio_FoodMaster.png)

**Platillos destacados**
![Platillos destacados en el inicio](docs/Inicio_destacadas.png)

**Menú**
![Menú por categorías](docs/Menu_FoodMaster.png)

**Reservas**
![Página de reservas](docs/Reservas_FoodMaster.png)

**Contacto**
![Página de contacto](docs/Contacto_FoodMaster.png)

### Panel de administración

**Inicio del panel**
![Inicio del panel de administración](docs/Panel_Administrador.png)

**Productos**
![Lista de productos](docs/Productos_Administrador.png)

**Nuevo producto**
![Formulario de nuevo producto](docs/Editar_Producto.png)

**Categorías**
![Lista de categorías](docs/Categoria.png)

**Reservas**
![Lista de reservas con filtros](docs/Reservas_Administrador.png)

**Detalle de una reserva confirmada**
![Detalle de una reserva confirmada](docs/Confirmacion_Reservas.png)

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

Sitio: http://127.0.0.1:8000 · Panel: /admin/login · Correos de prueba: http://localhost:8025

**Usuario de prueba (Solo instalación local):** admin@foodmaster.test / admin123

## Autor
Axell Yael Gonzalez Cortez · axellyae@gmail.com · ¿Quieres un sitio así para tu negocio? Contáctame.

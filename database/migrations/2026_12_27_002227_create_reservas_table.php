<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->string('email', 150);
            $table->string('telefono', 20);
            $table->date('fecha');
            # Hora del turno como texto "HH:MM" (siempre viene de la lista de horarios válidos)
            $table->string('hora', 5);
            $table->unsignedSmallInteger('personas');
            $table->text('comentarios')->nullable();
            # pendiente | confirmada | cancelada (ver App\Enums\EstadoReserva)
            $table->string('estado', 20)->default('pendiente');
            $table->timestamps();

            # Índice para calcular rápido el cupo ocupado de un día y una hora
            $table->index(['fecha', 'hora', 'estado']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservas');
    }
};

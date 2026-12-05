<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    # La funcion up() se utiliza para realizar cambios en la base de datos.
    # En este caso, agrega una nueva columna 'destacado' de tipo booleano 
    # a la tabla 'productos', con un valor predeterminado de false.
    public function up(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            $table->boolean('destacado')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    # La funcion down() se utiliza para revertir los cambios realizados por la migración. 
    # En este caso, elimina la columna 'destacado' de la tabla 'productos'.
    public function down(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            $table->dropColumn('destacado');
        });
    }
};

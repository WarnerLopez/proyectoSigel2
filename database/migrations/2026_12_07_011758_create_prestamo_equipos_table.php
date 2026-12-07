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
        Schema::create('prestamo_equipos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('prestamo_id');
            $table->unsignedBigInteger('equipo_id');

            $table->foreign('prestamo_id')
                ->references('id')
                ->on('prestamos')
                ->onDelete('restrict')
                ->onUpdate('cascade');

            $table->foreign('equipo_id')
                ->references('id')
                ->on('equipos')
                ->onDelete('restrict')
                ->onUpdate('cascade');

            $table->unique(
                ['prestamo_id', 'equipo_id'],
                'uq_prestamo_equipo'
            );
        });
    }

    
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prestamo_equipos');
    }
};

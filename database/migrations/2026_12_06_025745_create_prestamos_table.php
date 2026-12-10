<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('prestamos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('usuario_id');
            $table->dateTime('fecha_inicio');
            $table->dateTime('fecha_fin_prevista');

            $table->enum('estado', [
                'solicitado',
                'aprobado',
                'entregado',
                'devuelto',
                'cancelado'
            ])->default('solicitado');

            $table->text('observaciones')->nullable();
            $table->timestamp('creado_en')->useCurrent();

            $table->foreign('usuario_id')
                ->references('id')
                ->on('usuarios')
                ->onDelete('restrict')
                ->onUpdate('cascade');
        });

        DB::statement('ALTER TABLE prestamos ADD CONSTRAINT chk_fechas_prestamo CHECK (fecha_fin_prevista > fecha_inicio)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prestamos');
    }
};

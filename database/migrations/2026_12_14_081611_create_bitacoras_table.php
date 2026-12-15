<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bitacora', function (Blueprint $table) {

            $table->id();

            $table->foreignId('usuario_id')
                ->nullable()
                ->constrained('usuarios')
                ->restrictOnDelete();

            $table->string('accion', 50);
            $table->string('entidad', 100);
            $table->unsignedBigInteger('entidad_id');

            $table->json('valores_antes')->nullable();
            $table->json('valores_despues')->nullable();

            $table->timestamp('creado_en')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bitacora');
    }
};

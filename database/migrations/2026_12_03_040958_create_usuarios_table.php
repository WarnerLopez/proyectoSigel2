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
        Schema::create('usuarios', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('rol_id');
            $table->string('nombre', 120);
            $table->string('correo', 150)->unique();
            $table->string('password_hash', 255);
            $table->boolean('activo')->default(true);
            $table->unsignedInteger('intentos_fallidos')->default(0);
            $table->boolean('eliminado')->default(false);
            $table->timestamp('creado_en')->useCurrent();
            $table->unsignedInteger('categoria_id')->nullable();

            $table->foreign('rol_id')
                ->references('id')
                ->on('roles')
                ->onDelete('restrict')
                ->onUpdate('cascade');

            $table->foreign('categoria_id', 'fk_usuarios_categoria')
                ->references('id')
                ->on('categorias');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};

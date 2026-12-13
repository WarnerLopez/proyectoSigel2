<?php

namespace Database\Seeders;

use App\Models\Usuario;
use App\Models\Rol;
use App\Models\Categoria;
use Illuminate\Database\Seeder;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Rol::where('nombre', 'administrador')->firstOrFail();

        $operador = Rol::where('nombre', 'operador')->firstOrFail();

        $categoria = Categoria::where('nombre', 'Computadoras')->firstOrFail();

        Usuario::firstOrCreate(
            ['correo' => 'admin@sigel.com'],
            [
                'nombre' => 'Administrador SIGEL',
                'password_hash' => 'Admin123',
                'rol_id' => $admin->id,
                'categoria_id' => null
            ]
        );

        Usuario::firstOrCreate(
            ['correo' => 'operador@sigel.com'],
            [
                'nombre' => 'Operador SIGEL',
                'password_hash' => 'Operador123',
                'rol_id' => $operador->id,
                'categoria_id' => $categoria->id
            ]
        );
    }
}

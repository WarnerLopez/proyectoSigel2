<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        Categoria::firstOrCreate(
            ['nombre' => 'Computadoras'],
            ['dias_max_prestamo' => 7]
        );

        Categoria::firstOrCreate(
            ['nombre' => 'Proyectores'],
            ['dias_max_prestamo' => 3]
        );
    }
}
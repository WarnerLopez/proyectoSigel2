 <?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EquipoController;

// Rutas para gestionar equipos
Route::resource('equipos', EquipoController::class)
    ->parameters(['equipos' => 'equipo'])
    ->except(['index', 'show'])
    ->middleware(['auth', 'can:gestionar-equipos']);

// Rutas para consultar equipos
Route::resource('equipos', EquipoController::class)
    ->parameters(['equipos' => 'equipo'])
    ->only(['index', 'show'])
    ->middleware(['auth', 'can:consultar-equipos']);
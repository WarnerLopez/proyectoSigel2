<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EquipoController;

Route::resource('equipos', EquipoController::class)
    ->parameters(['equipos' => 'equipo']);

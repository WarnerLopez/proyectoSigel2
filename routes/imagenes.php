<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EquipoImagenController;

Route::middleware('auth')->group(function () {

    Route::post('/equipos/{equipo}/imagenes',
        [EquipoImagenController::class, 'store'])
        ->middleware('can:gestionar-imagenes-equipos')
        ->name('imagenes.store');

    Route::get('/imagenes/{imagen}',
        [EquipoImagenController::class, 'show'])
        ->middleware('can:consultar-equipos')
        ->name('imagenes.show');

    Route::delete('/imagenes/{imagen}',
        [EquipoImagenController::class, 'destroy'])
        ->middleware('can:gestionar-imagenes-equipos')
        ->name('imagenes.destroy');
});


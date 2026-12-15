<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalendarioController;

Route::middleware(['auth', 'can:consultar-equipos'])->group(function () {

    Route::get('/calendario', [CalendarioController::class, 'index'])
        ->name('calendario.index');

});
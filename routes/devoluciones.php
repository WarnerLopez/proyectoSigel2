<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DevolucionController;

Route::middleware(['auth', 'can:gestionar-devoluciones'])
    ->group(function () {

        Route::get('/devoluciones',
            [DevolucionController::class, 'index'])
            ->name('devoluciones.index');

        Route::get('/devoluciones/{prestamo}',
            [DevolucionController::class, 'show'])
            ->name('devoluciones.show');

        Route::post('/devoluciones/{prestamo}/devolver',
            [DevolucionController::class, 'devolver'])
            ->name('devoluciones.devolver');

    });

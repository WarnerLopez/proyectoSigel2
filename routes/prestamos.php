<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrestamoController;

Route::middleware(['auth', 'can:gestionar-prestamos'])
    ->group(function () {

        Route::get('/prestamos', [PrestamoController::class, 'index'])
            ->name('prestamos.index');

        Route::get('/prestamos/create', [PrestamoController::class, 'create'])
            ->name('prestamos.create');

        Route::post('/prestamos', [PrestamoController::class, 'store'])
            ->name('prestamos.store');

        Route::get('/prestamos/{prestamo}', [PrestamoController::class, 'show'])
            ->name('prestamos.show');

        Route::patch('/prestamos/{prestamo}/estado', [PrestamoController::class, 'cambiarEstado'])
            ->name('prestamos.estado');
    });
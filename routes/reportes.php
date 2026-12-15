<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReporteReservasController;
use App\Http\Controllers\ReporteUsoController;

Route::middleware(['auth', 'can:consultar-reporte-reservas'])
    ->group(function () {

        Route::get('/reportes/reservas',
            [ReporteReservasController::class, 'index'])
            ->name('reportes.reservas');

        Route::get('/reportes/reservas/csv',
            [ReporteReservasController::class, 'exportar'])
            ->name('reportes.reservas.csv');

        Route::get('/reportes/reservas/imprimir',
            [ReporteReservasController::class, 'imprimir'])
            ->name('reportes.reservas.imprimir');

    });

Route::middleware(['auth', 'can:consultar-reportes'])
    ->group(function () {

        Route::get('/reportes/uso',
            [ReporteUsoController::class, 'index'])
            ->name('reportes.uso');

        Route::get('/reportes/uso/csv',
            [ReporteUsoController::class, 'exportar'])
            ->name('reportes.uso.csv');

        Route::get('/reportes/uso/imprimir',
            [ReporteUsoController::class, 'imprimir'])
            ->name('reportes.uso.imprimir');

    });

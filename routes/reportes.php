<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReporteReservasController;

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

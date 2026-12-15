<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'mostrarLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.procesar');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});

require __DIR__ . '/proveedores.php';
require __DIR__ . '/equipos.php';
require __DIR__ . '/usuarios.php';
require __DIR__ . '/categorias.php';
require __DIR__ . '/imagenes.php';
require __DIR__ . '/prestamos.php';
require __DIR__ . '/devoluciones.php';
require __DIR__ . '/reportes.php';
require __DIR__ . '/calendario.php';

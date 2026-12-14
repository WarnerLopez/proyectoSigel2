<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;

Route::resource('usuarios', UsuarioController::class)
    ->parameters(['usuarios' => 'usuario'])
    ->except(['show'])
    ->middleware(['auth', 'can:gestionar-usuarios']);
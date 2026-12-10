<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProveedorController;

Route::resource('proveedores', ProveedorController::class)
    ->parameters(['proveedores' => 'proveedor']);

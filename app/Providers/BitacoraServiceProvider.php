<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Equipo;
use App\Models\Proveedor;
use App\Models\Prestamo;
use App\Models\PrestamoEquipo;
use App\Models\EquipoImagen;
use App\Observers\BitacoraObserver;

class BitacoraServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Equipo::observe(BitacoraObserver::class);
        Proveedor::observe(BitacoraObserver::class);
        Prestamo::observe(BitacoraObserver::class);
        PrestamoEquipo::observe(BitacoraObserver::class);
        EquipoImagen::observe(BitacoraObserver::class);
    }
}

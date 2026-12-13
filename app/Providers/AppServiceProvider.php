<?php

namespace App\Providers;
use App\Models\Usuario;
use Illuminate\Support\Facades\Gate;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('gestionar-usuarios', function (Usuario $usuario) {
            return $usuario->rol->nombre === 'administrador';
        });

        Gate::define('gestionar-categorias', function (Usuario $usuario) {
            return $usuario->rol->nombre === 'administrador';
        });

        Gate::define('consultar-equipos', function (Usuario $usuario) {
            return in_array($usuario->rol->nombre, ['administrador', 'operador']);
        });
        Gate::define('gestionar-equipos', function (Usuario $usuario) {
            return $usuario->rol->nombre === 'administrador';
        });

        Gate::define('gestionar-proveedores', function (Usuario $usuario) {
            return $usuario->rol->nombre === 'administrador';
        });

        Gate::define('gestionar-imagenes-equipos', function (Usuario $usuario) {
            return $usuario->rol->nombre === 'administrador';
        });

        Gate::define('gestionar-prestamos', function (Usuario $usuario) {
            return $usuario->rol->nombre === 'operador';
        });

        Gate::define('gestionar-devoluciones', function (Usuario $usuario) {
            return $usuario->rol->nombre === 'operador';
        });

        Gate::define('consultar-reportes', function (Usuario $usuario) {
            return $usuario->rol->nombre === 'administrador';
        });

        Gate::define('consultar-reporte-reservas', function (Usuario $usuario) {
            return $usuario->rol->nombre === 'administrador';
        });

    }
}

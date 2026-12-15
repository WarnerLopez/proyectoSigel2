<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

class PreferenciasPaginacion
{
    public function handle(Request $request, Closure $next): Response
    {
        $permitidos = ['5', '10', '15', '20', '25'];

        $cookies = [
            'equipos.index' => 'sigel_equipos_por_pagina',
            'categorias.index' => 'sigel_categorias_por_pagina',
            'usuarios.index' => 'usuarios_por_pagina',
            'prestamos.index' => 'sigel_prestamos_por_pagina',
            'proveedores.index' => 'sigel_proveedores_por_pagina',
            'devoluciones.index' => 'sigel_devoluciones_por_pagina',
            'reportes.reservas' => 'sigel_reservas_por_pagina',
            'reportes.uso' => 'sigel_uso_por_pagina'
        ];

        $ruta = $request->route()?->getName();

        if (!isset($cookies[$ruta])) {
            return $next($request);
        }

        $nombreCookie = $cookies[$ruta];

        $valor = $request->cookie($nombreCookie, '10');

        if (!in_array($valor, $permitidos, true)) {
            $valor = '10';
        }

        if ($request->has('por_pagina')) {

            $valor = $request->query('por_pagina');

            if (!in_array($valor, $permitidos, true)) {
                $valor = '10';
            }

            Cookie::queue(
                $nombreCookie,
                $valor,
                43200,
                '/',
                null,
                config('session.secure'),
                true,
                false,
                'lax'
            );
        }

        $request->attributes->set(
            'por_pagina',
            (int) $valor
        );

        return $next($request);
    }
}

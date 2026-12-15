<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Services\CalendarioService;
use Illuminate\Http\Request;

class CalendarioController extends Controller
{
    public function index(Request $request, CalendarioService $servicio)
    {
        $datos = $request->validate([
            'fecha' => 'nullable|date_format:Y-m-d',
            'categoria_id' => 'nullable|integer|exists:categorias,id'
        ]);

        $usuario = $request->user();

        $fecha = $datos['fecha'] ?? now()->format('Y-m-d');

        $categoriaId = $datos['categoria_id'] ?? null;

        $consulta = Categoria::where('eliminado', false);

        if ($usuario->rol->nombre === 'operador') {

            $consulta->where('id', $usuario->categoria_id);

            if ($categoriaId !== null &&
                (int) $categoriaId !== (int) $usuario->categoria_id) {
                abort(403);
            }
        }

        $categorias = $consulta->orderBy('nombre')->get();

        $resultado = $servicio->calcularDisponibilidad(
            $fecha,
            $usuario,
            $categoriaId
        );

        return view('calendario.index', [
            'semana' => $resultado['semana'],
            'matriz' => $resultado['matriz'],
            'categorias' => $categorias,
            'categoriaId' => $categoriaId,
            'fecha' => $fecha
        ]);
    }
}
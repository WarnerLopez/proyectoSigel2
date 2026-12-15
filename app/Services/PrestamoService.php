<?php

namespace App\Services;

use App\Models\Prestamo;
use App\Models\Equipo;
use App\Models\Usuario;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class PrestamoService
{
    public function registrar(array $datos, Usuario $usuario)
{
    return DB::transaction(function () use ($datos, $usuario) {

        $fechaInicio = Carbon::parse($datos['fecha_inicio']);
        $fechaFin = Carbon::parse($datos['fecha_fin_prevista']);

        $equipos = Equipo::with('categoria')
            ->whereIn('id', $datos['equipos'])
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        if ($equipos->count() !== count($datos['equipos'])) {
            throw ValidationException::withMessages([
                'equipos' => 'Uno o varios equipos no existen.'
            ]);
        }

        foreach ($equipos as $equipo) {

            if ($equipo->estado !== 'disponible') {
                throw ValidationException::withMessages([
                    'equipos' => 'El equipo '.$equipo->nombre.' no está disponible.'
                ]);
            }

            if (!$equipo->categoria || $equipo->categoria->eliminado) {
                throw ValidationException::withMessages([
                    'equipos' => 'La categoría del equipo no está disponible.'
                ]);
            }

            if ($usuario->rol->nombre === 'operador' &&
                $usuario->categoria_id != $equipo->categoria_id) {
                abort(403);
            }

            $fechaMaxima = $fechaInicio->copy()
                ->addDays($equipo->categoria->dias_max_prestamo);

            if ($fechaFin->gt($fechaMaxima)) {
                throw ValidationException::withMessages([
                    'fecha_fin_prevista' => 'Se supera el plazo permitido para '.$equipo->nombre.'.'
                ]);
            }

            if ($this->existeTraslape(
                $equipo->id,
                $fechaInicio,
                $fechaFin
            )) {
                throw ValidationException::withMessages([
                    'equipos' => 'El equipo '.$equipo->nombre.' ya tiene una reserva para esas fechas.'
                ]);
            }
        }

        $prestamo = Prestamo::create([
            'usuario_id' => $usuario->id,
            'fecha_inicio' => $fechaInicio,
            'fecha_fin_prevista' => $fechaFin,
            'observaciones' => $datos['observaciones'] ?? null
        ]);

        foreach ($equipos as $equipo) {
            $prestamo->detalles()->create([
                'equipo_id' => $equipo->id
            ]);
        }

        return $prestamo;
    });
}

    public function existeTraslape($equipoId, $fechaInicio, $fechaFin)
    {
        return Prestamo::whereIn('estado', [
            'solicitado',
            'aprobado',
            'entregado'
        ])
        ->whereHas('detalles', function ($consulta) use ($equipoId) {
            $consulta->where('equipo_id', $equipoId);
        })
        ->where('fecha_inicio', '<', $fechaFin)
        ->where('fecha_fin_prevista', '>', $fechaInicio)
        ->exists();
    }

   public function verificarAcceso(Prestamo $prestamo, Usuario $usuario)
    {
        if ($usuario->rol->nombre === 'administrador') {
            return;
        }

        if ($usuario->rol->nombre !== 'operador') {
            abort(403);
        }

        if (!$usuario->categoria || $usuario->categoria->eliminado) {
            abort(403);
        }

        $prestamo->loadMissing('detalles.equipo');

        foreach ($prestamo->detalles as $detalle) {
            if (!$detalle->equipo ||
                $detalle->equipo->categoria_id != $usuario->categoria_id) {
                abort(403);
            }
        }
    }

    public function cambiarEstado(Prestamo $prestamo, $estado, Usuario $usuario)
    {
        return DB::transaction(function () use ($prestamo, $estado, $usuario) {

            $prestamo = Prestamo::lockForUpdate()
                ->findOrFail($prestamo->id);

            $this->verificarAcceso($prestamo, $usuario);

            $transiciones = [
                'solicitado' => ['aprobado', 'cancelado'],
                'aprobado' => ['entregado', 'cancelado'],
                'entregado' => [],
                'devuelto' => [],
                'cancelado' => []
            ];

            $permitidos = $transiciones[$prestamo->estado] ?? [];

            if (!in_array($estado, $permitidos, true)) {
                throw ValidationException::withMessages([
                    'estado' => 'No se permite este cambio de estado.'
                ]);
            }

            $prestamo->estado = $estado;
            $prestamo->save();

            return $prestamo;
        });
    }
}
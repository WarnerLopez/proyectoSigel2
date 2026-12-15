<?php

namespace App\Services;

use App\Models\Prestamo;
use App\Models\Usuario;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DevolucionService
{
    public function verificarAcceso(Prestamo $prestamo, Usuario $usuario)
    {
        if ($usuario->rol->nombre !== 'operador') {
            abort(403);
        }

        if (!$usuario->categoria || $usuario->categoria->eliminado) {
            abort(403, 'No tiene una categoria valida asignada.');
        }

        $prestamo->loadMissing('detalles.equipo');

        if ($prestamo->detalles->isEmpty()) {
            abort(403, 'El prestamo no tiene equipos asignados.');
        }

        foreach ($prestamo->detalles as $detalle) {

            if (
                !$detalle->equipo ||
                $detalle->equipo->categoria_id != $usuario->categoria_id
            ) {
                abort(403, 'No tiene permiso para gestionar este prestamo.');
            }
        }
    }

    public function devolver($id, Usuario $usuario)
    {
        return DB::transaction(function () use ($id, $usuario) {

            $prestamo = Prestamo::lockForUpdate()
                ->findOrFail($id);

            $this->verificarAcceso($prestamo, $usuario);

            if ($prestamo->estado !== 'entregado') {

                throw ValidationException::withMessages([
                    'estado' => 'El prestamo debe estar entregado.'
                ]);
            }

            // Regla individual 24
            $moraService = new MoraService();

            $diasMora = $moraService->calcular(
                $prestamo->fecha_fin_prevista
            );

            // Actualizar el prestamo
            $prestamo->estado = 'devuelto';
            $prestamo->dias_mora = $diasMora;
            $prestamo->save();

            // Registrar la fecha real de devolucion
            $fechaDevolucion = now();

            foreach ($prestamo->detalles as $detalle) {

                $detalle->fecha_devolucion = $fechaDevolucion;
                $detalle->save();
            }

            return $prestamo;
        });
    }
}

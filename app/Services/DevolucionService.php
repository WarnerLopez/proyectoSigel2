<?php

namespace App\Services;

use App\Models\Prestamo;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DevolucionService
{
    public function devolver($id)
    {
        return DB::transaction(function () use ($id) {

            $prestamo = Prestamo::lockForUpdate()
                ->findOrFail($id);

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

            foreach ($prestamo->detalles()->get() as $detalle) {

                $detalle->fecha_devolucion = $fechaDevolucion;
                $detalle->save();
            }

            return $prestamo;
        });
    }
}

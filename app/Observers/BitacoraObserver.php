<?php

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use App\Services\BitacoraService;

class BitacoraObserver
{
    public function created(Model $modelo): void
    {
        $servicio = new BitacoraService();

        $servicio->registrar(
            'crear',
            $modelo->getTable(),
            $modelo->getKey(),
            null,
            $this->limpiarDatos($modelo->getAttributes())
        );
    }

    public function updated(Model $modelo): void
    {
        $servicio = new BitacoraService();

        $cambios = $this->limpiarDatos(
            $modelo->getChanges()
        );

        if (empty($cambios)) {
            return;
        }

        $anteriores = Arr::only(
            $modelo->getRawOriginal(),
            array_keys($cambios)
        );

        $servicio->registrar(
            'editar',
            $modelo->getTable(),
            $modelo->getKey(),
            $anteriores,
            $cambios
        );
    }

    public function deleted(Model $modelo): void
    {
        $servicio = new BitacoraService();

        $servicio->registrar(
            'eliminar',
            $modelo->getTable(),
            $modelo->getKey(),
            $this->limpiarDatos($modelo->getRawOriginal()),
            null
        );
    }

    private function limpiarDatos(array $datos): array
    {
        return Arr::except($datos, [
            'password',
            'password_hash',
            'remember_token',
            'token',
            'updated_at',
            'actualizado_en'
        ]);
    }
}

<?php

namespace App\Services;

use DateTime;

class MoraService
{
    public function calcular($fechaFin): int
    {
        $fechaServidor = new DateTime();

        $fechaFin = new DateTime($fechaFin);

        $fechaServidor->setTime(0, 0, 0);

        $fechaFin->setTime(0, 0, 0);

        $diasMora = 0;

        if ($fechaServidor > $fechaFin) {

            $diferencia = $fechaFin->diff($fechaServidor);

            $diasMora = $diferencia->days;
        }

        return $diasMora;
    }
}

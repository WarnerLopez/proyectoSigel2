<?php

namespace App\Services;

use DateTime;
use DateTimeZone;

class MoraService
{
    public function calcular($fechaFin): int
    {
        $zonaHoraria = new DateTimeZone(
            config('app.timezone')
        );

        $fechaServidor = new DateTime('now', $zonaHoraria);

        $fechaFin = new DateTime($fechaFin, $zonaHoraria);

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

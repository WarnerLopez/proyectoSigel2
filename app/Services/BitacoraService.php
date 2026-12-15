<?php

namespace App\Services;

use App\Models\Bitacora;
use Illuminate\Support\Facades\Auth;

class BitacoraService
{
    public function registrar(
        $accion,
        $entidad,
        $entidadId,
        $antes = null,
        $despues = null
    )
    {
        Bitacora::create([
            'usuario_id' => Auth::id(),
            'accion' => $accion,
            'entidad' => $entidad,
            'entidad_id' => $entidadId,
            'valores_antes' => $antes,
            'valores_despues' => $despues
        ]);
    }
}

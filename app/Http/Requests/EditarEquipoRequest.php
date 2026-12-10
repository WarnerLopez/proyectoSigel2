<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class EditarEquipoRequest extends CrearEquipoRequest
{
    public function rules(): array
    {
        $reglas = parent::rules();

        $reglas['codigo'] = [
            'required',
            'string',
            'max:50',
            Rule::unique('equipos', 'codigo')
                ->ignore($this->route('equipo')->id)
        ];

        return $reglas;
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CrearPrestamoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('gestionar-prestamos');
    }

    public function rules(): array
    {
        return [
            'fecha_inicio' => 'required|date_format:Y-m-d\TH:i',

            'fecha_fin_prevista' => [
                'required',
                'date_format:Y-m-d\TH:i',
                'after:fecha_inicio'
            ],

            'equipos' => 'required|array|min:1',

            'equipos.*' => 'required|integer|distinct|exists:equipos,id',

            'observaciones' => 'nullable|string|max:2000'
        ];
    }
}
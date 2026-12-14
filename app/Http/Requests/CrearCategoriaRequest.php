<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CrearCategoriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('gestionar-categorias');
    }

    public function rules(): array
    {
        return [
            'nombre' => 'required|string|max:100|unique:categorias,nombre',
            'dias_max_prestamo' => 'required|integer|min:1|max:4294967295'
        ];
    }
}
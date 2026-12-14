<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EditarCategoriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('gestionar-categorias');
    }

    public function rules(): array
    {
        $categoria = $this->route('categoria');

        return [
            'nombre' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categorias', 'nombre')
                    ->ignore($categoria->id)
            ],

            'dias_max_prestamo' => 'required|integer|min:1|max:4294967295'
        ];
    }
}
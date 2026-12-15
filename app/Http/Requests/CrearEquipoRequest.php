<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CrearEquipoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('gestionar-equipos');
    }

    public function rules(): array
    {
        return [
            'categoria_id' => [
                'required',
                'integer',
                Rule::exists('categorias', 'id')
                    ->where('eliminado', false)
            ],

            'codigo' => 'required|string|max:50|unique:equipos,codigo',
            'nombre' => 'required|string|max:100',
            'estado' => 'required|in:disponible,mantenimiento,fuera_servicio',
            'version' => 'nullable|string|max:50'
        ];
    }

    public function messages(): array
    {
        return [
            'categoria_id.required' => 'Seleccione una categoria.',
            'categoria_id.integer' => 'La categoria no es valida.',
            'categoria_id.exists' => 'La categoria no existe o fue eliminada.',

            'codigo.required' => 'El codigo es obligatorio.',
            'codigo.unique' => 'El codigo ya existe.',
            'codigo.max' => 'El codigo no puede superar los 50 caracteres.',

            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.max' => 'El nombre no puede superar los 100 caracteres.',

            'estado.required' => 'Seleccione un estado.',
            'estado.in' => 'El estado seleccionado no es valido.',

            'version.max' => 'La version no puede superar los 50 caracteres.'
        ];
    }
}

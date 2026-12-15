<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CrearProveedorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('gestionar-proveedores');
    }

    public function rules(): array
    {
        return [
            'nombre' => 'required|string|max:100',
            'telefono' => 'nullable|string|max:30',
            'correo' => 'nullable|email|max:100',
            'direccion' => 'nullable|string|max:255',
            'informacion_general' => 'nullable|string'
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.max' => 'El nombre no puede superar los 100 caracteres.',
            'telefono.max' => 'El telefono no puede superar los 30 caracteres.',
            'correo.email' => 'Ingrese un correo valido.',
            'correo.max' => 'El correo no puede superar los 100 caracteres.',
            'direccion.max' => 'La direccion no puede superar los 255 caracteres.'
        ];
    }
}


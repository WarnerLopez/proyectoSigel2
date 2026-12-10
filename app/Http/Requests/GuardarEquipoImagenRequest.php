<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GuardarEquipoImagenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'imagenes' => 'required|array',
            'imagenes.*' => 'required|image|mimes:jpg,jpeg,png,webp|extensions:jpg,jpeg,png,webp|max:2048'        ];
    }

    public function messages(): array
    {
        return [
            'imagenes.required' => 'Seleccione al menos una imagen.',
            'imagenes.array' => 'Las imagenes no son validas.',
            'imagenes.*.image' => 'El archivo debe ser una imagen.',
            'imagenes.*.mimes' => 'Solo se permiten imagenes JPG, JPEG, PNG y WEBP.',
            'imagenes.*.max' => 'La imagen no puede superar los 2 MB.'
        ];
    }
}


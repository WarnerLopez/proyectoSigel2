<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Rol;

class EditarUsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('gestionar-usuarios');
    }

    public function rules(): array
    {
        $usuario = $this->route('usuario');

        $esOperador = Rol::where('id', $this->input('rol_id'))
            ->where('nombre', 'operador')
            ->exists();

        return [
            'nombre' => 'required|string|max:120',

            'correo' => [
                'required',
                'email',
                'max:150',
                Rule::unique('usuarios', 'correo')->ignore($usuario->id)
            ],

            'password' => 'nullable|string|min:8|confirmed',
            'rol_id' => 'required|integer|exists:roles,id',

            'categoria_id' => [
                'nullable',
                Rule::requiredIf($esOperador),
                'integer',
                Rule::exists('categorias', 'id')
                    ->where('eliminado', false)
            ],

            'activo' => 'required|boolean'
        ];
    }
}
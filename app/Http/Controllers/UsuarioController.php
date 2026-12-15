<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Rol;
use App\Models\Categoria;
use App\Http\Requests\CrearUsuarioRequest;
use App\Http\Requests\EditarUsuarioRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UsuarioController extends Controller
{
    public function index(Request $request)
    {
        $busqueda = $request->input('busqueda');

        $consulta = Usuario::with(['rol', 'categoria'])
            ->where('eliminado', false);

        if ($request->filled('busqueda')) {
            $consulta->where(function ($query) use ($busqueda) {
                $query->where('nombre', 'like', '%' . $busqueda . '%')
                    ->orWhere('correo', 'like', '%' . $busqueda . '%');
            });
        }

        $usuarios = $consulta->orderBy('id', 'desc')
            ->paginate(request()->attributes->get('por_pagina', 10))
            ->withQueryString();

        return view('usuarios.index', compact('usuarios', 'busqueda'));
    }

    public function create()
    {
        $roles = Rol::orderBy('nombre')->get();

        $categorias = Categoria::where('eliminado', false)
            ->orderBy('nombre')
            ->get();

        return view('usuarios.crear', compact('roles', 'categorias'));
    }

    public function store(CrearUsuarioRequest $request)
    {
        $datos = $request->validated();

        $rol = Rol::findOrFail($datos['rol_id']);

        $usuario = new Usuario();

        $usuario->nombre = $datos['nombre'];
        $usuario->correo = $datos['correo'];
        $usuario->password_hash = $datos['password'];
        $usuario->rol_id = $datos['rol_id'];

        $usuario->categoria_id = $rol->nombre === 'operador'
            ? $datos['categoria_id']
            : null;

        $usuario->activo = $datos['activo'];

        $usuario->save();

        return redirect()->route('usuarios.index')
            ->with('mensaje', 'Usuario registrado correctamente.');
    }

    public function edit(Usuario $usuario)
    {
        abort_if($usuario->eliminado, 404);

        $roles = Rol::orderBy('nombre')->get();

        $categorias = Categoria::where('eliminado', false)
            ->orderBy('nombre')
            ->get();

        return view('usuarios.editar', compact(
            'usuario',
            'roles',
            'categorias'
        ));
    }

    public function update(EditarUsuarioRequest $request, Usuario $usuario)
    {
        abort_if($usuario->eliminado, 404);

        $datos = $request->validated();

        $rol = Rol::findOrFail($datos['rol_id']);

        if ($usuario->id == Auth::id()) {

            if (!$datos['activo'] || $rol->nombre !== 'administrador') {

                return back()->withErrors([
                    'activo' => 'No puede desactivar su propia cuenta ni cambiar su rol.'
                ])->withInput();
            }
        }

        $usuario->nombre = $datos['nombre'];
        $usuario->correo = $datos['correo'];
        $usuario->rol_id = $datos['rol_id'];

        $usuario->categoria_id = $rol->nombre === 'operador'
            ? $datos['categoria_id']
            : null;

        $usuario->activo = $datos['activo'];

        if ($request->filled('password')) {
            $usuario->password_hash = $datos['password'];
        }

        $usuario->save();

        return redirect()->route('usuarios.index')
            ->with('mensaje', 'Usuario actualizado correctamente.');
    }

    public function destroy(Usuario $usuario)
    {
        abort_if($usuario->eliminado, 404);

        if ($usuario->id == Auth::id()) {

            return redirect()->route('usuarios.index')
                ->withErrors([
                    'usuario' => 'No puede eliminar su propia cuenta.'
                ]);
        }

        $usuario->eliminado = true;
        $usuario->activo = false;

        $usuario->save();

        return redirect()->route('usuarios.index')
            ->with('mensaje', 'Usuario eliminado correctamente.');
    }
}
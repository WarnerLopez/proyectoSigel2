<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Http\Requests\CrearCategoriaRequest;
use App\Http\Requests\EditarCategoriaRequest;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'busqueda' => 'nullable|string|max:100'
        ]);

        $busqueda = $request->input('busqueda');

        $consulta = Categoria::where('eliminado', false);

        if ($request->filled('busqueda')) {
            $consulta->where('nombre', 'like', '%' . $busqueda . '%');
        }

        $categorias = $consulta->orderBy('nombre')
            ->paginate(request()->attributes->get('por_pagina', 10))
            ->withQueryString();

        return view('categorias.index', compact('categorias', 'busqueda'));
    }

    public function create()
    {
        return view('categorias.crear');
    }

    public function store(CrearCategoriaRequest $request)
    {
        Categoria::create($request->validated());

        return redirect()->route('categorias.index')
            ->with('mensaje', 'Categoria registrada correctamente.');
    }

    public function edit(Categoria $categoria)
    {
        abort_if($categoria->eliminado, 404);

        return view('categorias.editar', compact('categoria'));
    }

    public function update(
        EditarCategoriaRequest $request,
        Categoria $categoria
    ) {
        abort_if($categoria->eliminado, 404);

        $categoria->update($request->validated());

        return redirect()->route('categorias.index')
            ->with('mensaje', 'Categoria actualizada correctamente.');
    }

    public function destroy(Categoria $categoria)
    {
        abort_if($categoria->eliminado, 404);

        $tieneUsuarios = $categoria->usuarios()
            ->where('eliminado', false)
            ->exists();

        $tieneEquipos = $categoria->equipos()->exists();

        if ($tieneUsuarios || $tieneEquipos) {
            return redirect()->route('categorias.index')
                ->withErrors([
                    'categoria' => 'No se puede eliminar una categoria con usuarios o equipos asociados.'
                ]);
        }

        $categoria->eliminado = true;
        $categoria->save();

        return redirect()->route('categorias.index')
            ->with('mensaje', 'Categoria eliminada correctamente.');
    }
}
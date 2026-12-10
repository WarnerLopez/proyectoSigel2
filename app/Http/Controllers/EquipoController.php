<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Http\Requests\CrearEquipoRequest;
use App\Http\Requests\EditarEquipoRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class EquipoController extends Controller
{
    public function index()
    {
        $equipos = Equipo::orderBy('id', 'desc')
            ->paginate(10);

        return view('equipos.index', compact('equipos'));
    }

    public function create()
    {
        $categorias = $this->obtenerCategorias();

        return view('equipos.crear', compact('categorias'));
    }

    public function store(CrearEquipoRequest $request)
    {
        $this->validarCategoria($request->categoria_id);

        Equipo::create($request->validated());

        return redirect()->route('equipos.index')
            ->with('mensaje', 'Equipo registrado correctamente.');
    }

    public function show(Equipo $equipo)
    {
        return view('equipos.detalle', compact('equipo'));
    }

    public function edit(Equipo $equipo)
    {
        $categorias = $this->obtenerCategorias();

        return view('equipos.editar', compact('equipo', 'categorias'));
    }

    public function update(EditarEquipoRequest $request, Equipo $equipo)
    {
        $this->validarCategoria($request->categoria_id);

        $equipo->update($request->validated());

        return redirect()->route('equipos.index')
            ->with('mensaje', 'Equipo actualizado correctamente.');
    }

    public function destroy(Equipo $equipo)
    {
        $equipo->delete();

        return redirect()->route('equipos.index')
            ->with('mensaje', 'Equipo eliminado correctamente.');
    }

    private function obtenerCategorias()
    {
        if (!Schema::hasTable('categorias')) {
            return collect();
        }

        return DB::table('categorias')
            ->whereNull('eliminado_en')
            ->orderBy('nombre')
            ->get();
    }

    private function validarCategoria($categoriaId)
    {
        $categorias = $this->obtenerCategorias();

        if (!$categorias->contains('id', $categoriaId)) {
            abort(422, 'La categoria seleccionada no existe.');
        }
    }
}

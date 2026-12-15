<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Categoria;
use App\Models\Prestamo;
use App\Http\Requests\CrearEquipoRequest;
use App\Http\Requests\EditarEquipoRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Validation\ValidationException;

class EquipoController extends Controller
{
    public function index()
    {
        $usuario = Auth::user();

        $consulta = Equipo::with('categoria');

        if ($usuario->rol->nombre === 'operador') {

            if (!$usuario->categoria || $usuario->categoria->eliminado) {
                abort(403, 'No tiene una categoria valida asignada.');
            }

            $consulta->where('categoria_id', $usuario->categoria_id);
        }

        $equipos = $consulta->orderBy('id', 'desc')
            ->paginate(request()->attributes->get('por_pagina', 10));

        return view('equipos.index', compact('equipos'));
    }

    public function create()
    {
        $categorias = $this->obtenerCategorias();

        return view('equipos.crear', compact('categorias'));
    }

    public function store(CrearEquipoRequest $request)
    {
        DB::transaction(function () use ($request) {

            Equipo::create($request->validated());
        });

        return redirect()->route('equipos.index')
            ->with('mensaje', 'Equipo registrado correctamente.');
    }

    public function show(Equipo $equipo)
    {
        $usuario = Auth::user();

        if ($usuario->rol->nombre === 'operador') {

            if (!$usuario->categoria || $usuario->categoria->eliminado) {
                abort(403, 'No tiene una categoria valida asignada.');
            }

            if ($equipo->categoria_id != $usuario->categoria_id) {
                abort(403, 'No tiene permiso para consultar este equipo.');
            }
        }

        $equipo->load(['categoria', 'imagenes']);

        $recientes = json_decode(
            request()->cookie('equipos_recientes', '[]'),
            true
        );

        if (!is_array($recientes)) {
            $recientes = [];
        }

        $recientes = array_filter($recientes, function ($id) use ($equipo) {

            return is_int($id) && $id > 0 && $id != $equipo->id;

        });

        array_unshift($recientes, (int) $equipo->id);

        $recientes = array_slice(array_unique($recientes), 0, 5);

        $consulta = Equipo::whereIn('id', $recientes);

        if ($usuario->rol->nombre === 'operador') {

            $consulta->where('categoria_id', $usuario->categoria_id);
        }

        $equiposRecientes = $consulta->get()
            ->sortBy(function ($item) use ($recientes) {

                return array_search($item->id, $recientes);
            });

        Cookie::queue(
            'equipos_recientes',
            json_encode($equiposRecientes->pluck('id')->values()->all()),
            43200,
            '/',
            null,
            config('session.secure'),
            true,
            false,
            'lax'
        );

        return view('equipos.detalle', compact(
            'equipo',
            'equiposRecientes'
        ));
    }

    public function edit(Equipo $equipo)
    {
        $categorias = $this->obtenerCategorias();

        return view('equipos.editar', compact('equipo', 'categorias'));
    }

    public function update(EditarEquipoRequest $request, Equipo $equipo)
    {
        DB::transaction(function () use ($request, $equipo) {

            $equipo = Equipo::lockForUpdate()
                ->findOrFail($equipo->id);

            if (
                $equipo->categoria_id != $request->categoria_id ||
                $equipo->estado !== $request->estado
            ) {
                if ($this->tienePrestamosActivos($equipo->id)) {

                    throw ValidationException::withMessages([
                        'equipo' => 'No se puede cambiar la categoria o el estado de un equipo con prestamos activos.'
                    ]);
                }
            }

            $equipo->update($request->validated());
        });

        return redirect()->route('equipos.index')
            ->with('mensaje', 'Equipo actualizado correctamente.');
    }

    public function destroy(Equipo $equipo)
    {
        DB::transaction(function () use ($equipo) {

            $equipo = Equipo::lockForUpdate()
                ->findOrFail($equipo->id);

            if ($this->tienePrestamosActivos($equipo->id)) {

                throw ValidationException::withMessages([
                    'equipo' => 'No se puede eliminar un equipo con prestamos activos.'
                ]);
            }

            $equipo->delete();
        });

        return redirect()->route('equipos.index')
            ->with('mensaje', 'Equipo eliminado correctamente.');
    }

    private function obtenerCategorias()
    {
        return Categoria::where('eliminado', false)
            ->orderBy('nombre')
            ->get();
    }

    private function tienePrestamosActivos($equipoId)
    {
        return Prestamo::whereIn('estado', [
            'solicitado',
            'aprobado',
            'entregado'
        ])
        ->whereHas('detalles', function ($consulta) use ($equipoId) {

            $consulta->where('equipo_id', $equipoId);

        })->exists();
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Prestamo;
use App\Models\Equipo;
use App\Services\PrestamoService;
use App\Http\Requests\CrearPrestamoRequest;
use Illuminate\Http\Request;

class PrestamoController extends Controller
{
    public function index(Request $request)
    {
        $usuario = $request->user();

        $consulta = Prestamo::with(['usuario', 'detalles.equipo']);

        if ($usuario->rol->nombre === 'operador') {

            if (!$usuario->categoria || $usuario->categoria->eliminado) {
                abort(403);
            }

            $consulta->whereHas('detalles')
                ->whereDoesntHave('detalles', function ($detalle) use ($usuario) {
                    $detalle->whereDoesntHave('equipo', function ($equipo) use ($usuario) {
                        $equipo->where('categoria_id', $usuario->categoria_id);
                    });
                });
        }

        $prestamos = $consulta->orderByDesc('id')->paginate(request()->attributes->get('por_pagina', 10));

        return view('prestamos.index', compact('prestamos'));
    }

   public function create(Request $request)
    {
        $usuario = $request->user();

        $datos = $request->validate([
            'equipo_id' => 'nullable|integer|exists:equipos,id',
            'fecha' => 'nullable|date_format:Y-m-d'
        ]);

        $consulta = Equipo::with('categoria')
            ->where('estado', 'disponible')
            ->whereHas('categoria', function ($categoria) {
                $categoria->where('eliminado', false);
            });

        if ($usuario->rol->nombre === 'operador') {

            if (!$usuario->categoria || $usuario->categoria->eliminado) {
                abort(403);
            }

            $consulta->where('categoria_id', $usuario->categoria_id);
        }

        $equipos = $consulta->orderBy('nombre')->get();

        $equipoSeleccionado = $datos['equipo_id'] ?? null;

        if ($equipoSeleccionado !== null) {

            if (!$equipos->contains('id', $equipoSeleccionado)) {
                abort(403);
            }
        }

        $fechaInicio = isset($datos['fecha'])
            ? $datos['fecha'] . 'T08:00'
            : '';

        return view('prestamos.crear', compact(
            'equipos',
            'equipoSeleccionado',
            'fechaInicio'
        ));
    }

    public function store(
        CrearPrestamoRequest $request,
        PrestamoService $servicio
    ) {
        $prestamo = $servicio->registrar(
            $request->validated(),
            $request->user()
        );

        return redirect()
            ->route('prestamos.show', $prestamo)
            ->with('mensaje', 'Préstamo registrado correctamente.');
    }

    public function show(
        Request $request,
        Prestamo $prestamo,
        PrestamoService $servicio
    ) {
        $servicio->verificarAcceso($prestamo, $request->user());

        $prestamo->loadMissing(['usuario', 'detalles.equipo']);

        return view('prestamos.detalle', compact('prestamo'));
    }

    public function cambiarEstado(
        Request $request,
        Prestamo $prestamo,
        PrestamoService $servicio
    ) {
        $datos = $request->validate([
            'estado' => 'required|in:aprobado,entregado,cancelado'
        ]);

        $servicio->cambiarEstado(
            $prestamo,
            $datos['estado'],
            $request->user()
        );

        return redirect()
            ->route('prestamos.show', $prestamo)
            ->with('mensaje', 'Estado actualizado correctamente.');
    }
}
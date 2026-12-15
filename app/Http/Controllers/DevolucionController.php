<?php

namespace App\Http\Controllers;

use App\Models\Prestamo;
use App\Services\DevolucionService;
use Illuminate\Support\Facades\Auth;

class DevolucionController extends Controller
{
    public function index()
    {
        $usuario = Auth::user();

        if (!$usuario->categoria || $usuario->categoria->eliminado) {
            abort(403, 'No tiene una categoria valida asignada.');
        }

        $prestamos = Prestamo::with(['usuario', 'detalles.equipo'])
            ->where('estado', 'entregado')
            ->whereHas('detalles')
            ->whereDoesntHave('detalles', function ($detalle) use ($usuario) {

                $detalle->whereDoesntHave('equipo', function ($equipo) use ($usuario) {

                    $equipo->where('categoria_id', $usuario->categoria_id);

                });
            })
            ->orderBy('id', 'desc')
            ->paginate(request()->attributes->get('por_pagina', 10));

        return view('devoluciones.index', compact('prestamos'));
    }

    public function show(Prestamo $prestamo)
    {
        $servicio = new DevolucionService();

        $servicio->verificarAcceso($prestamo, Auth::user());

        $prestamo->loadMissing(['usuario', 'detalles.equipo']);

        return view('devoluciones.detalle', compact('prestamo'));
    }

    public function devolver(Prestamo $prestamo)
    {
        $servicio = new DevolucionService();

        $servicio->devolver($prestamo->id, Auth::user());

        return redirect()->route('devoluciones.show', $prestamo->id)
            ->with('mensaje', 'Prestamo devuelto correctamente.');
    }
}

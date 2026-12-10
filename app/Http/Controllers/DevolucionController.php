<?php

namespace App\Http\Controllers;

use App\Models\Prestamo;
use App\Services\DevolucionService;

class DevolucionController extends Controller
{
    public function index()
    {
        $prestamos = Prestamo::where('estado', 'entregado')
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('devoluciones.index', compact('prestamos'));
    }

    public function show(Prestamo $prestamo)
    {
        $prestamo->load('detalles.equipo');

        return view('devoluciones.detalle', compact('prestamo'));
    }

    public function devolver(Prestamo $prestamo)
    {
        $servicio = new DevolucionService();

        $servicio->devolver($prestamo->id);

        return redirect()->route('devoluciones.show', $prestamo->id)
            ->with('mensaje', 'Prestamo devuelto correctamente.');
    }
}

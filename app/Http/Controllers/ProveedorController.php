<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use App\Http\Requests\CrearProveedorRequest;
use App\Http\Requests\EditarProveedorRequest;
use Illuminate\Support\Facades\DB;

class ProveedorController extends Controller
{
    public function index()
    {
        $proveedores = Proveedor::orderBy('id', 'desc')
            ->paginate(request()->attributes->get('por_pagina', 10));

        return view('proveedores.index', compact('proveedores'));
    }

    public function create()
    {
        return view('proveedores.crear');
    }

    public function store(CrearProveedorRequest $request)
    {
        DB::transaction(function () use ($request) {

            Proveedor::create($request->validated());

        });

        return redirect()->route('proveedores.index')
            ->with('mensaje', 'Proveedor registrado correctamente.');
    }

    public function show(Proveedor $proveedor)
    {
        return view('proveedores.detalle', compact('proveedor'));
    }

    public function edit(Proveedor $proveedor)
    {
        return view('proveedores.editar', compact('proveedor'));
    }

    public function update(
        EditarProveedorRequest $request,
        Proveedor $proveedor
    ) {
        DB::transaction(function () use ($request, $proveedor) {

            $proveedor = Proveedor::lockForUpdate()
                ->findOrFail($proveedor->id);

            $proveedor->update($request->validated());

        });

        return redirect()->route('proveedores.index')
            ->with('mensaje', 'Proveedor actualizado correctamente.');
    }

    public function destroy(Proveedor $proveedor)
    {
        DB::transaction(function () use ($proveedor) {

            $proveedor = Proveedor::lockForUpdate()
                ->findOrFail($proveedor->id);

            $proveedor->delete();

        });

        return redirect()->route('proveedores.index')
            ->with('mensaje', 'Proveedor eliminado correctamente.');
    }
}


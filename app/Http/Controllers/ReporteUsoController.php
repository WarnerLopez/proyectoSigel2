<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReporteUsoController extends Controller
{
    public function index(Request $request)
    {
        $this->validarFiltros($request);

        $equipos = $this->obtenerEquipos($request)
            ->paginate(request()->attributes->get('por_pagina', 10))
            ->withQueryString();

        return view('reportes.uso', compact('equipos'));
    }

    public function imprimir(Request $request)
    {
        $this->validarFiltros($request);

        $equipos = $this->obtenerEquipos($request)->get();

        return view('reportes.imprimir_uso', compact('equipos'));
    }

    public function exportar(Request $request)
    {
        $this->validarFiltros($request);

        $equipos = $this->obtenerEquipos($request);

        return response()->streamDownload(function () use ($equipos) {

            $archivo = fopen('php://output', 'w');

            fwrite($archivo, "\xEF\xBB\xBF");

            fputcsv($archivo, [
                'Codigo',
                'Equipo',
                'Categoria',
                'Cantidad de solicitudes'
            ], ';');

            foreach ($equipos->cursor() as $equipo) {

                fputcsv($archivo, [
                    $this->textoCsv($equipo->codigo),
                    $this->textoCsv($equipo->nombre),
                    $this->textoCsv($equipo->categoria),
                    $equipo->cantidad
                ], ';');
            }

            fclose($archivo);

        }, 'reporte_mayor_uso.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8'
        ]);
    }

    private function textoCsv($texto)
    {
        $texto = (string) $texto;

        if (preg_match('/^[\s]*[=+\-@]/', $texto)) {
            return "'" . $texto;
        }

        return $texto;
    }

    private function validarFiltros(Request $request)
    {
        $reglas = [
            'fecha_inicio' => 'nullable|date_format:Y-m-d',
            'fecha_fin' => 'nullable|date_format:Y-m-d'
        ];

        if ($request->filled('fecha_inicio')) {

            $reglas['fecha_fin'] .= '|after_or_equal:fecha_inicio';
        }

        $request->validate($reglas, [
            'fecha_inicio.date_format' => 'La fecha inicial no es valida.',
            'fecha_fin.date_format' => 'La fecha final no es valida.',
            'fecha_fin.after_or_equal' => 'La fecha final no puede ser anterior a la fecha inicial.'
        ]);
    }

    private function obtenerEquipos(Request $request)
    {
        $consulta = DB::table('equipos')
            ->join('categorias', 'equipos.categoria_id', '=', 'categorias.id')
            ->join('prestamo_equipos', 'equipos.id', '=', 'prestamo_equipos.equipo_id')
            ->join('prestamos', 'prestamo_equipos.prestamo_id', '=', 'prestamos.id')
            ->select(
                'equipos.id',
                'equipos.codigo',
                'equipos.nombre',
                'categorias.nombre as categoria'
            )
            ->selectRaw('COUNT(DISTINCT prestamos.id) as cantidad');

        if ($request->filled('fecha_inicio')) {

            $consulta->whereDate(
                'prestamos.creado_en',
                '>=',
                $request->fecha_inicio
            );
        }

        if ($request->filled('fecha_fin')) {

            $consulta->whereDate(
                'prestamos.creado_en',
                '<=',
                $request->fecha_fin
            );
        }

        return $consulta->groupBy(
            'equipos.id',
            'equipos.codigo',
            'equipos.nombre',
            'categorias.nombre'
        )
        ->orderByDesc('cantidad')
        ->orderBy('equipos.id');
    }
}

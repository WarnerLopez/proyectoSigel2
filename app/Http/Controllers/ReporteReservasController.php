<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReporteReservasController extends Controller
{
    public function index(Request $request)
    {
        $this->validarFiltros($request);

        $usuarios = DB::table('usuarios')
            ->orderBy('nombre')
            ->get(['id', 'nombre']);

        $reservas = $this->obtenerReservas($request)
            ->paginate(10)
            ->withQueryString();

        return view('reportes.reservas', compact(
            'usuarios',
            'reservas'
        ));
    }

    public function exportar(Request $request)
    {
        $this->validarFiltros($request);

        $reservas = $this->obtenerReservas($request);

        return response()->streamDownload(function () use ($reservas) {

            $archivo = fopen('php://output', 'w');

            fputcsv($archivo, [
                'Prestamo',
                'Usuario',
                'Codigo',
                'Equipo',
                'Fecha de inicio',
                'Fecha prevista',
                'Estado'
            ]);

            foreach ($reservas->cursor() as $reserva) {

                fputcsv($archivo, [
                    $reserva->id,
                    $this->textoCsv($reserva->usuario),
                    $this->textoCsv($reserva->codigo),
                    $this->textoCsv($reserva->equipo),
                    $reserva->fecha_inicio,
                    $reserva->fecha_fin_prevista,
                    $reserva->estado
                ]);
            }

            fclose($archivo);

        }, 'reporte_reservas.csv', [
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
        $request->validate([
            'usuario_id' => 'nullable|integer|exists:usuarios,id',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio'
        ]);
    }

    private function obtenerReservas(Request $request)
    {
        $consulta = DB::table('prestamos')
            ->join('usuarios', 'prestamos.usuario_id', '=', 'usuarios.id')
            ->join('prestamo_equipos', 'prestamos.id', '=', 'prestamo_equipos.prestamo_id')
            ->join('equipos', 'prestamo_equipos.equipo_id', '=', 'equipos.id')
            ->select(
                'prestamos.id',
                'usuarios.nombre as usuario',
                'equipos.codigo',
                'equipos.nombre as equipo',
                'prestamos.fecha_inicio',
                'prestamos.fecha_fin_prevista',
                'prestamos.estado'
            );

        if ($request->filled('usuario_id')) {
            $consulta->where('usuarios.id', $request->usuario_id);
        }

        if ($request->filled('fecha_inicio')) {
            $consulta->whereDate(
                'prestamos.fecha_inicio',
                '>=',
                $request->fecha_inicio
            );
        }

        if ($request->filled('fecha_fin')) {
            $consulta->whereDate(
                'prestamos.fecha_inicio',
                '<=',
                $request->fecha_fin
            );
        }

        return $consulta->orderBy('prestamos.id', 'desc')
            ->orderBy('prestamo_equipos.id');
    }
}

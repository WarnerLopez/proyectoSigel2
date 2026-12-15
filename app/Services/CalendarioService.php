<?php

namespace App\Services;

use Carbon\Carbon;
use App\Models\Equipo;
use App\Models\Usuario;
use App\Models\Prestamo;

class CalendarioService
{
    public function obtenerSemana($fecha)
    {
        $inicio = Carbon::parse($fecha)
            ->startOfWeek(Carbon::MONDAY);

        $fin = $inicio->copy()->addWeek();

        $dias = [];

        for ($i = 0; $i < 7; $i++) {
            $dias[] = $inicio->copy()->addDays($i);
        }

        return [
            'inicio' => $inicio,
            'fin' => $fin,
            'dias' => $dias
        ];
    }

    public function obtenerEquipos(Usuario $usuario, $categoriaId = null)
    {
        $consulta = Equipo::with('categoria')
            ->whereHas('categoria', function ($consulta) {
                $consulta->where('eliminado', false);
            });

        if ($usuario->rol->nombre === 'operador') {

            if (!$usuario->categoria || $usuario->categoria->eliminado) {
                abort(403);
            }

            $consulta->where('categoria_id', $usuario->categoria_id);

        } elseif ($usuario->rol->nombre !== 'administrador') {
            abort(403);
        }

        if ($categoriaId !== null) {
            $consulta->where('categoria_id', $categoriaId);
        }

        return $consulta->orderBy('nombre')->get();
    }
    public function obtenerReservas($equipos, $inicio, $fin)
    {
        return Prestamo::with('detalles')
            ->whereIn('estado', [
                'solicitado',
                'aprobado',
                'entregado'
            ])
            ->where('fecha_inicio', '<', $fin)
            ->where('fecha_fin_prevista', '>', $inicio)
            ->whereHas('detalles', function ($consulta) use ($equipos) {
                $consulta->whereIn('equipo_id', $equipos->pluck('id'));
            })
            ->get();
    }
    public function calcularDisponibilidad($fecha, Usuario $usuario, $categoriaId = null)
    {
        $semana = $this->obtenerSemana($fecha);

        $equipos = $this->obtenerEquipos($usuario, $categoriaId);

        $reservas = $this->obtenerReservas(
            $equipos,
            $semana['inicio'],
            $semana['fin']
        );

        $reservasPorEquipo = [];

        foreach ($reservas as $reserva) {
            foreach ($reserva->detalles as $detalle) {
                $reservasPorEquipo[$detalle->equipo_id][] = $reserva;
            }
        }

        $matriz = [];

        foreach ($equipos as $equipo) {

            $disponibilidad = [];

            foreach ($semana['dias'] as $dia) {

                $inicioDia = $dia->copy()->startOfDay();
                $finDia = $inicioDia->copy()->addDay();

                $estado = 'libre';

                if ($equipo->estado !== 'disponible') {
                    $estado = 'no_disponible';
                } else {

                    $intervalos = [];

                    foreach ($reservasPorEquipo[$equipo->id] ?? [] as $reserva) {

                        $inicioReserva = Carbon::parse($reserva->fecha_inicio);
                        $finReserva = Carbon::parse($reserva->fecha_fin_prevista);

                        if ($inicioReserva < $finDia && $finReserva > $inicioDia) {
                            $intervalos[] = [
                                'inicio' => $inicioReserva,
                                'fin' => $finReserva
                            ];
                        }
                    }

                    if (!empty($intervalos)) {

                        $estado = 'parcial';

                        usort($intervalos, function ($a, $b) {
                            return $a['inicio']->timestamp
                                <=> $b['inicio']->timestamp;
                        });

                        $cubiertoHasta = $inicioDia->copy();

                        foreach ($intervalos as $intervalo) {

                            if ($intervalo['inicio'] > $cubiertoHasta) {
                                break;
                            }

                            if ($intervalo['fin'] > $cubiertoHasta) {
                                $cubiertoHasta = $intervalo['fin']->copy();
                            }
                        }

                        if ($cubiertoHasta >= $finDia) {
                            $estado = 'ocupado';
                        }
                    }
                }

                $disponibilidad[$dia->format('Y-m-d')] = $estado;
            }

            $matriz[] = [
                'equipo' => $equipo,
                'disponibilidad' => $disponibilidad
            ];
        }

        return [
            'semana' => $semana,
            'matriz' => $matriz
        ];
    }
}
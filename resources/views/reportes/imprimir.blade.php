<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <title>Imprimir reporte de reservas - SIGEL</title>

    <style>
        body {
            font-family: Arial, sans-serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }

        @media print {
            .no-imprimir {
                display: none;
            }
        }
    </style>

</head>
<body>

    <h1>SIGEL</h1>

    <h2>Reporte de reservas por usuario</h2>

    <p>Fecha de impresion: {{ now()->format('d/m/Y H:i') }}</p>

    <p>Fecha inicial: {{ request('fecha_inicio') ?: 'Sin limite' }}</p>

    <p>Fecha final: {{ request('fecha_fin') ?: 'Sin limite' }}</p>

    <table>

        <thead>
            <tr>
                <th>Prestamo</th>
                <th>Usuario</th>
                <th>Codigo</th>
                <th>Equipo</th>
                <th>Fecha de inicio</th>
                <th>Fecha prevista</th>
                <th>Estado</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($reservas as $reserva)

                <tr>
                    <td>{{ $reserva->id }}</td>
                    <td>{{ $reserva->usuario }}</td>
                    <td>{{ $reserva->codigo }}</td>
                    <td>{{ $reserva->equipo }}</td>
                    <td>{{ $reserva->fecha_inicio }}</td>
                    <td>{{ $reserva->fecha_fin_prevista }}</td>
                    <td>{{ $reserva->estado }}</td>
                </tr>

            @empty

                <tr>
                    <td colspan="7">
                        No se encontraron reservas.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

    <p>Total de registros: {{ $reservas->count() }}</p>

    <div class="no-imprimir">

        <button type="button" onclick="window.print()">
            Imprimir
        </button>

        <a href="{{ route('reportes.reservas', request()->only([
            'usuario_id',
            'fecha_inicio',
            'fecha_fin'
        ])) }}">
            Regresar
        </a>

    </div>

</body>
</html>

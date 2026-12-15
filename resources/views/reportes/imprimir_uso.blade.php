<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <title>Imprimir reporte de mayor uso - SIGEL</title>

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

    <h2>Reporte de dispositivos de mayor uso</h2>

    <p>Fecha de impresion: {{ now()->format('d/m/Y H:i') }}</p>

    <p>Fecha inicial: {{ request('fecha_inicio') ?: 'Sin limite' }}</p>

    <p>Fecha final: {{ request('fecha_fin') ?: 'Sin limite' }}</p>

    <table>

        <thead>
            <tr>
                <th>Codigo</th>
                <th>Equipo</th>
                <th>Categoria</th>
                <th>Cantidad de solicitudes</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($equipos as $equipo)

                <tr>
                    <td>{{ $equipo->codigo }}</td>
                    <td>{{ $equipo->nombre }}</td>
                    <td>{{ $equipo->categoria }}</td>
                    <td>{{ $equipo->cantidad }}</td>
                </tr>

            @empty

                <tr>
                    <td colspan="4">
                        No se encontraron solicitudes.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

    <p>Total de equipos: {{ $equipos->count() }}</p>

    <div class="no-imprimir">

        <button type="button" onclick="window.print()">
            Imprimir
        </button>

        <a href="{{ route('reportes.uso', request()->only([
            'fecha_inicio',
            'fecha_fin'
        ])) }}">
            Regresar
        </a>

    </div>

</body>
</html>

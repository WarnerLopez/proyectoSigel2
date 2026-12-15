
<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Imprimir reporte de mayor uso - SIGEL</title>

    <link rel="stylesheet"
          href="{{ asset('css/bootstrap.min.css') }}">

    <style>

        body {
            font-family: Arial, sans-serif;
            background-color: white;
        }

        @media print {

            .no-imprimir {
                display: none;
            }

            .container {
                max-width: 100%;
            }

            table {
                font-size: 12px;
            }

        }

    </style>

</head>

<body>

    <div class="container py-4">

        <div class="text-center mb-4">

            <h1>SIGEL</h1>

            <p>Sistema de Gestión de Préstamos de Equipos</p>

            <h3>Reporte de dispositivos de mayor uso</h3>

        </div>

        <hr>

        <p>

            <strong>Fecha de impresión:</strong>
            {{ now()->format('d/m/Y H:i') }}

        </p>

        <p>

            <strong>Fecha inicial:</strong>
            {{ request('fecha_inicio') ?: 'Sin límite' }}

        </p>

        <p>

            <strong>Fecha final:</strong>
            {{ request('fecha_fin') ?: 'Sin límite' }}

        </p>

        <table class="table table-bordered">

            <thead class="table-light">

                <tr>
                    <th>Código</th>
                    <th>Equipo</th>
                    <th>Categoría</th>
                    <th>Cantidad de solicitudes</th>
                </tr>

            </thead>

            <tbody>

                @forelse ($equipos as $equipo)

                    <tr>

                        <td>{{ $equipo->codigo }}</td>

                        <td>{{ $equipo->nombre }}</td>

                        <td>{{ $equipo->categoria }}</td>

                        <td class="text-center">
                            {{ $equipo->cantidad }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="text-center">
                            No se encontraron solicitudes.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

        <p>

            <strong>Total de equipos:</strong>
            {{ $equipos->count() }}

        </p>

        <hr>

        <p class="text-center text-muted small">

            SIGEL v2 - Universidad Técnica Nacional

        </p>

        <div class="no-imprimir mt-4">

            <button type="button"
                    class="btn btn-primary"
                    onclick="window.print()">

                Imprimir

            </button>

            <a href="{{ route('reportes.uso', request()->only([
                'fecha_inicio',
                'fecha_fin'
            ])) }}"
               class="btn btn-secondary">

                Regresar

            </a>

        </div>

    </div>

</body>

</html>

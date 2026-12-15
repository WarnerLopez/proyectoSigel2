<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de dispositivos de mayor uso - SIGEL</title>
</head>
<body>

    <h1>Reporte de dispositivos de mayor uso</h1>

    <a href="{{ route('dashboard') }}">Regresar</a>

    <br><br>

    @if ($errors->any())

        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

    @endif

    <form action="{{ route('reportes.uso') }}" method="GET">

        <label>Fecha inicial:</label>

        <input type="date" name="fecha_inicio"
               value="{{ request('fecha_inicio') }}">

        <br><br>

        <label>Fecha final:</label>

        <input type="date" name="fecha_fin"
               value="{{ request('fecha_fin') }}">

        <br><br>

        <button type="submit">Buscar</button>

        <a href="{{ route('reportes.uso') }}">
            Limpiar filtros
        </a>

    </form>

    <br>

    <table border="1" cellpadding="8">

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

    <p>Total de equipos: {{ $equipos->total() }}</p>

    {{ $equipos->links() }}

    <br><br>

    <a href="{{ route('reportes.uso.csv', request()->only([
        'fecha_inicio',
        'fecha_fin'
    ])) }}">
        Exportar CSV
    </a>

    <a href="{{ route('reportes.uso.imprimir', request()->only([
        'fecha_inicio',
        'fecha_fin'
    ])) }}">
        Imprimir reporte
    </a>

</body>
</html>

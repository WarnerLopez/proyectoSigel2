<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de reservas - SIGEL</title>

    <style>
        @media print {
            .no-imprimir, form, nav {
                display: none;
            }
        }
    </style>

</head>
<body>

    <h1>Reporte de reservas por usuario</h1>

    <a href="{{ route('dashboard') }}" class="no-imprimir">
        Regresar
    </a>

    <br><br>

    @if ($errors->any())

        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

    @endif

    <form action="{{ route('reportes.reservas') }}" method="GET">

        <label>Usuario:</label>

        <select name="usuario_id">

            <option value="">Todos los usuarios</option>

            @foreach ($usuarios as $usuario)

                <option value="{{ $usuario->id }}"
                    @selected(request('usuario_id') == $usuario->id)>

                    {{ $usuario->nombre }}

                </option>

            @endforeach

        </select>

        <br><br>

        <label>Fecha inicial:</label>

        <input type="date" name="fecha_inicio"
               value="{{ request('fecha_inicio') }}">

        <br><br>

        <label>Fecha final:</label>

        <input type="date" name="fecha_fin"
               value="{{ request('fecha_fin') }}">

        <br><br>

        <button type="submit">Buscar</button>

        <a href="{{ route('reportes.reservas') }}">
            Limpiar filtros
        </a>

    </form>

    <br>

    <table border="1" cellpadding="8">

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

    <br>

    <p>Total de registros: {{ $reservas->total() }}</p>

    {{ $reservas->links() }}

    <br><br>

    <div class="no-imprimir">

        <a href="{{ route('reportes.reservas.csv', request()->only([
            'usuario_id',
            'fecha_inicio',
            'fecha_fin'
        ])) }}">
            Exportar CSV
        </a>

        <a href="{{ route('reportes.reservas.imprimir', request()->only([
            'usuario_id',
            'fecha_inicio',
            'fecha_fin'
        ])) }}">
            Imprimir reporte
        </a>

    </div>

</body>
</html>

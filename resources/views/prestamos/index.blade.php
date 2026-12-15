<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de préstamos</title>
</head>
<body>

    <h1>Gestión de préstamos</h1>

    <a href="{{ route('dashboard') }}">Volver al menú</a>
    <a href="{{ route('prestamos.create') }}">Nuevo préstamo</a>

    @if(session('mensaje'))
        <p>{{ session('mensaje') }}</p>
    @endif

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Equipos</th>
                <th>Fecha de inicio</th>
                <th>Fecha final prevista</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @forelse($prestamos as $prestamo)
                <tr>
                    <td>{{ $prestamo->id }}</td>
                    <td>{{ $prestamo->usuario->nombre }}</td>

                    <td>
                        @foreach($prestamo->detalles as $detalle)
                            {{ $detalle->equipo->nombre ?? 'Equipo eliminado' }}
                            <br>
                        @endforeach
                    </td>

                    <td>{{ $prestamo->fecha_inicio }}</td>
                    <td>{{ $prestamo->fecha_fin_prevista }}</td>
                    <td>{{ $prestamo->estado }}</td>

                    <td>
                        <a href="{{ route('prestamos.show', $prestamo) }}">
                            Ver detalle
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No hay préstamos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $prestamos->links() }}

</body>
</html>
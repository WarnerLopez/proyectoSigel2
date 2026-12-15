<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle del préstamo</title>
</head>
<body>

    <h1>Detalle del préstamo #{{ $prestamo->id }}</h1>

    <a href="{{ route('prestamos.index') }}">Volver a préstamos</a>

    @if(session('mensaje'))
        <p>{{ session('mensaje') }}</p>
    @endif

    @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <p>Usuario: {{ $prestamo->usuario->nombre }}</p>

    <p>Fecha de inicio: {{ $prestamo->fecha_inicio }}</p>

    <p>Fecha final prevista: {{ $prestamo->fecha_fin_prevista }}</p>

    <p>Estado: {{ $prestamo->estado }}</p>

    <p>Observaciones: {{ $prestamo->observaciones ?? 'Sin observaciones' }}</p>

    <h2>Equipos del préstamo</h2>

    <table border="1">
        <thead>
            <tr>
                <th>Código</th>
                <th>Nombre</th>
                <th>Fecha de devolución</th>
            </tr>
        </thead>

        <tbody>
            @foreach($prestamo->detalles as $detalle)
                <tr>
                    <td>{{ $detalle->equipo->codigo ?? 'No disponible' }}</td>
                    <td>{{ $detalle->equipo->nombre ?? 'Equipo eliminado' }}</td>
                    <td>{{ $detalle->fecha_devolucion ?? 'Pendiente' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2>Cambiar estado</h2>

    @if(in_array($prestamo->estado, ['solicitado', 'aprobado']))

        <form action="{{ route('prestamos.estado', $prestamo) }}" method="POST">
            @csrf
            @method('PATCH')

            <label for="estado">Nuevo estado:</label>

            <select name="estado" id="estado" required>

                @if($prestamo->estado === 'solicitado')
                    <option value="aprobado">Aprobado</option>
                @endif

                @if($prestamo->estado === 'aprobado')
                    <option value="entregado">Entregado</option>
                @endif

                <option value="cancelado">Cancelado</option>

            </select>

            <button type="submit">Actualizar estado</button>

        </form>

    @else
        <p>No hay cambios de estado disponibles desde esta pantalla.</p>
    @endif

</body>
</html>
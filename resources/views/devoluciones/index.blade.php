<!DOCTYPE html>
<html lang="es">
<head>
    <title>Devoluciones - SIGEL</title>
</head>
<body>

    <h1>Devoluciones de prestamos</h1>

    <table border="1" cellpadding="8">

        <thead>
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Fecha de inicio</th>
                <th>Fecha prevista</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($prestamos as $prestamo)

                <tr>
                    <td>{{ $prestamo->id }}</td>
                    <td>{{ $prestamo->usuario_id }}</td>
                    <td>{{ $prestamo->fecha_inicio }}</td>
                    <td>{{ $prestamo->fecha_fin_prevista }}</td>
                    <td>{{ $prestamo->estado }}</td>

                    <td>
                        <a href="{{ route('devoluciones.show', $prestamo->id) }}">
                            Ver detalle
                        </a>
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="6">
                        No hay prestamos pendientes de devolucion.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

    <br>

    {{ $prestamos->links() }}

</body>
</html>

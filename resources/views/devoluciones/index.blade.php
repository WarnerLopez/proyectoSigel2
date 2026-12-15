<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <title>Devoluciones - SIGEL</title>
</head>
<body>

    <h1>Devoluciones de prestamos</h1>

    <a href="{{ route('dashboard') }}">Regresar</a>

    <br><br>

    @if (session('mensaje'))
        <p style="color: green;">
            {{ session('mensaje') }}
        </p>
    @endif

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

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
                    <td>{{ $prestamo->usuario->nombre ?? 'Sin usuario' }}</td>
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

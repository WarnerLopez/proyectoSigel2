<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <title>Detalle del prestamo - SIGEL</title>
</head>
<body>

    <h1>Detalle del prestamo</h1>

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

    <p>ID: {{ $prestamo->id }}</p>

    <p>Usuario: {{ $prestamo->usuario->nombre ?? 'Sin usuario' }}</p>

    <p>Fecha de inicio: {{ $prestamo->fecha_inicio }}</p>

    <p>Fecha prevista: {{ $prestamo->fecha_fin_prevista }}</p>

    <p>Estado: {{ $prestamo->estado }}</p>

    <p>Observaciones: {{ $prestamo->observaciones }}</p>

    @if ($prestamo->estado === 'devuelto')

        <p>Dias de mora: {{ $prestamo->dias_mora }}</p>

    @endif

    <h2>Equipos del prestamo</h2>

    <table border="1" cellpadding="8">

        <tr>
            <th>Codigo</th>
            <th>Equipo</th>
            <th>Fecha de devolucion</th>
        </tr>

        @foreach ($prestamo->detalles as $detalle)

            <tr>
                <td>{{ $detalle->equipo?->codigo }}</td>
                <td>{{ $detalle->equipo?->nombre }}</td>
                <td>
                    {{ $detalle->fecha_devolucion ?? 'Pendiente' }}
                </td>
            </tr>

        @endforeach

    </table>

    <br>

    @if ($prestamo->estado === 'entregado')

        <form action="{{ route('devoluciones.devolver', $prestamo->id) }}"
              method="POST">

            @csrf

            <button type="submit"
                onclick="return confirm('Desea registrar la devolucion?')">
                Registrar devolucion
            </button>

        </form>

    @endif

    <br>

    <a href="{{ route('devoluciones.index') }}">
        Regresar
    </a>

</body>
</html>

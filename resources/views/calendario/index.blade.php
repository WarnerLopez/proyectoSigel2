<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calendario de disponibilidad</title>
</head>
<body>

    <h1>Calendario de disponibilidad</h1>

    <a href="{{ route('dashboard') }}">Volver al inicio</a>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="GET" action="{{ route('calendario.index') }}">

        <label for="fecha">Fecha:</label>

        <input type="date" name="fecha" id="fecha"
            value="{{ $fecha }}">

        <label for="categoria_id">Categoría:</label>

        <select name="categoria_id" id="categoria_id">

            <option value="">Todas las permitidas</option>

            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->id }}"
                    @selected($categoriaId == $categoria->id)>
                    {{ $categoria->nombre }}
                </option>
            @endforeach

        </select>

        <button type="submit">Consultar</button>

    </form>

    <hr>

    <h2>
        Semana del {{ $semana['inicio']->format('d/m/Y') }}
        al {{ $semana['dias'][6]->format('d/m/Y') }}
    </h2>

    <a href="{{ route('calendario.index', [
        'fecha' => $semana['inicio']->copy()->subWeek()->format('Y-m-d'),
        'categoria_id' => $categoriaId
    ]) }}">
        Semana anterior
    </a>

    |

    <a href="{{ route('calendario.index', [
        'fecha' => $semana['fin']->format('Y-m-d'),
        'categoria_id' => $categoriaId
    ]) }}">
        Semana siguiente
    </a>

    <hr>

    <x-calendario-semanal
        :semana="$semana"
        :matriz="$matriz"
    />

</body>
</html>
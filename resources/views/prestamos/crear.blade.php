<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo préstamo</title>
</head>
<body>

    <h1>Registrar préstamo</h1>

    <a href="{{ route('prestamos.index') }}">Volver a préstamos</a>

    |

    <a href="{{ route('calendario.index') }}">Volver al calendario</a>

    @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('prestamos.store') }}" method="POST">
        @csrf

        <p>
            <label for="fecha_inicio">Fecha de inicio:</label>
            <input type="datetime-local"
                   id="fecha_inicio"
                   name="fecha_inicio"
                   value="{{ old('fecha_inicio', $fechaInicio) }}"
                   required>
        </p>

        <p>
            <label for="fecha_fin_prevista">Fecha final prevista:</label>
            <input type="datetime-local"
                   id="fecha_fin_prevista"
                   name="fecha_fin_prevista"
                   value="{{ old('fecha_fin_prevista') }}"
                   required>
        </p>

        <h3>Seleccionar equipos</h3>

        @forelse($equipos as $equipo)
            <p>
                <label>
                    <input type="checkbox"
                           name="equipos[]"
                           value="{{ $equipo->id }}"
                           @checked(in_array(
                               $equipo->id,
                               (array) old(
                                   'equipos',
                                   session()->hasOldInput()
                                       ? []
                                       : [$equipoSeleccionado]
                               )
                           ))>

                    {{ $equipo->codigo }} -
                    {{ $equipo->nombre }} -
                    {{ $equipo->categoria->nombre }}
                </label>
            </p>
        @empty
            <p>No hay equipos habilitados para solicitar.</p>
        @endforelse

        <p>
            <label for="observaciones">Observaciones:</label>
            <br>
            <textarea id="observaciones"
                      name="observaciones"
                      rows="4"
                      maxlength="2000">{{ old('observaciones') }}</textarea>
        </p>

        <button type="submit" @disabled($equipos->isEmpty())>
            Registrar préstamo
        </button>

    </form>

</body>
</html>
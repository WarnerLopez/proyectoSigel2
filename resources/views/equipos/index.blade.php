<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <title>Equipos - SIGEL</title>
</head>
<body>

    <h1>Gestion de equipos</h1>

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

    <a href="{{ route('dashboard') }}">Regresar</a>

    @can('gestionar-equipos')

        <a href="{{ route('equipos.create') }}">
            Registrar equipo
        </a>

    @endcan

    <br><br>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>ID</th>
                <th>Codigo</th>
                <th>Nombre</th>
                <th>Categoria</th>
                <th>Estado</th>
                <th>Version</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($equipos as $equipo)

                <tr>
                    <td>{{ $equipo->id }}</td>
                    <td>{{ $equipo->codigo }}</td>
                    <td>{{ $equipo->nombre }}</td>
                    <td>{{ $equipo->categoria->nombre ?? 'Sin categoria' }}</td>
                    <td>{{ $equipo->estado }}</td>
                    <td>{{ $equipo->version }}</td>

                    <td>

                        <a href="{{ route('equipos.show', $equipo->id) }}">
                            Ver
                        </a>

                        @can('gestionar-equipos')

                            <a href="{{ route('equipos.edit', $equipo->id) }}">
                                Editar
                            </a>

                            <form action="{{ route('equipos.destroy', $equipo->id) }}"
                                  method="POST"
                                  style="display: inline;">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    onclick="return confirm('Desea eliminar este equipo?')">
                                    Eliminar
                                </button>

                            </form>

                        @endcan

                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="7">
                        No hay equipos registrados.
                    </td>
                </tr>

            @endforelse

        </tbody>
    </table>

    <br>

    {{ $equipos->links() }}

</body>
</html>

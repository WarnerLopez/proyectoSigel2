<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestion de usuarios - SIGEL</title>
</head>
<body>

    <h1>Gestion de usuarios</h1>

    <a href="{{ route('dashboard') }}">Volver al menu</a>
    <a href="{{ route('usuarios.create') }}">Crear usuario</a>

    @if(session('mensaje'))
        <p>{{ session('mensaje') }}</p>
    @endif

    @foreach($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach

    <form method="GET" action="{{ route('usuarios.index') }}">
        <input type="text" name="busqueda"
               value="{{ $busqueda }}"
               placeholder="Buscar por nombre o correo">

        <button type="submit">Buscar</button>

        <a href="{{ route('usuarios.index') }}">Limpiar</a>
    </form>

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Rol</th>
                <th>Categoria</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @forelse($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario->id }}</td>
                    <td>{{ $usuario->nombre }}</td>
                    <td>{{ $usuario->correo }}</td>
                    <td>{{ $usuario->rol->nombre }}</td>
                    <td>{{ $usuario->categoria->nombre ?? 'Sin categoria' }}</td>
                    <td>{{ $usuario->activo ? 'Activo' : 'Inactivo' }}</td>

                    <td>
                        <a href="{{ route('usuarios.edit', $usuario) }}">
                            Editar
                        </a>

                        @if($usuario->id != auth()->id())
                            <form method="POST"
                                  action="{{ route('usuarios.destroy', $usuario) }}"
                                  onsubmit="return confirm('Desea eliminar este usuario?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit">Eliminar</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No se encontraron usuarios.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $usuarios->links() }}

</body>
</html>
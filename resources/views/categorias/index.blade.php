<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestion de categorias - SIGEL</title>
</head>
<body>

    <h1>Gestion de categorias</h1>

    <a href="{{ route('dashboard') }}">Volver al menu</a>
    <a href="{{ route('categorias.create') }}">Crear categoria</a>

    @if(session('mensaje'))
        <p>{{ session('mensaje') }}</p>
    @endif

    @foreach($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach

    <form method="GET" action="{{ route('categorias.index') }}">

        <input type="text" name="busqueda"
               value="{{ $busqueda }}"
               placeholder="Buscar categoria">

        <button type="submit">Buscar</button>

        <a href="{{ route('categorias.index') }}">Limpiar</a>

    </form>

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Dias maximos de prestamo</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @forelse($categorias as $categoria)
                <tr>
                    <td>{{ $categoria->id }}</td>
                    <td>{{ $categoria->nombre }}</td>
                    <td>{{ $categoria->dias_max_prestamo }}</td>

                    <td>
                        <a href="{{ route('categorias.edit', $categoria) }}">
                            Editar
                        </a>

                        <form method="POST"
                              action="{{ route('categorias.destroy', $categoria) }}"
                              onsubmit="return confirm('Desea eliminar esta categoria?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No se encontraron categorias.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $categorias->links() }}

</body>
</html>
<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <title>Proveedores - SIGEL</title>
</head>
<body>

    <h1>Gestion de proveedores</h1>

    @if (session('mensaje'))
        <p style="color: green;">
            {{ session('mensaje') }}
        </p>
    @endif

    <a href="{{ route('proveedores.create') }}">
        Registrar proveedor
    </a>

    <br><br>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Telefono</th>
                <th>Correo</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($proveedores as $proveedor)
                <tr>
                    <td>{{ $proveedor->id }}</td>
                    <td>{{ $proveedor->nombre }}</td>
                    <td>{{ $proveedor->telefono }}</td>
                    <td>{{ $proveedor->correo }}</td>

                    <td>
                        <a href="{{ route('proveedores.show', $proveedor->id) }}">
                            Ver
                        </a>

                        <a href="{{ route('proveedores.edit', $proveedor->id) }}">
                            Editar
                        </a>

                        <form action="{{ route('proveedores.destroy', $proveedor->id) }}"
                              method="POST"
                              style="display: inline;">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                onclick="return confirm('Desea eliminar este proveedor?')">
                                Eliminar
                            </button>

                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">
                        No hay proveedores registrados.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <br>

    {{ $proveedores->links() }}

</body>
</html>

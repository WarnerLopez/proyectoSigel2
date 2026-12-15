<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <title>Detalle del equipo - SIGEL</title>
</head>
<body>

    <h1>Detalle del equipo</h1>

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

    <p>ID: {{ $equipo->id }}</p>

    <p>Codigo: {{ $equipo->codigo }}</p>

    <p>Nombre: {{ $equipo->nombre }}</p>

    <p>Categoria: {{ $equipo->categoria->nombre ?? 'Sin categoria' }}</p>

    <p>Estado: {{ $equipo->estado }}</p>

    <p>Version: {{ $equipo->version }}</p>

    <hr>

    <h2>Imagenes del equipo</h2>

    @forelse ($equipo->imagenes as $imagen)

        <img src="{{ route('imagenes.show', $imagen->id) }}"
             width="200"
             alt="Imagen del equipo">

        <br><br>

        @can('gestionar-imagenes-equipos')

            <form action="{{ route('imagenes.destroy', $imagen->id) }}"
                  method="POST">

                @csrf
                @method('DELETE')

                <button type="submit"
                    onclick="return confirm('Desea eliminar esta imagen?')">
                    Eliminar imagen
                </button>

            </form>

        @endcan

        <br>

    @empty

        <p>No hay imagenes registradas.</p>

    @endforelse

    @can('gestionar-imagenes-equipos')

        <h2>Agregar imagenes</h2>

        <form action="{{ route('imagenes.store', $equipo->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <input type="file"
                   name="imagenes[]"
                   accept=".jpg,.jpeg,.png,.webp"
                   multiple
                   required>

            <p>Tamaño maximo: 2 MB por imagen.</p>

            <button type="submit">Guardar imagenes</button>

        </form>

    @endcan

    <hr>

    @can('gestionar-equipos')

        <a href="{{ route('equipos.edit', $equipo->id) }}">
            Editar equipo
        </a>

    @endcan

    <a href="{{ route('equipos.index') }}">
        Regresar
    </a>

</body>
</html>

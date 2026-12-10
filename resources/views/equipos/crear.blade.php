<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <title>Registrar equipo - SIGEL</title>
</head>
<body>

    <h1>Registrar equipo</h1>

    <a href="{{ route('equipos.index') }}">Regresar</a>

    <br><br>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    @if ($categorias->isEmpty())
        <p style="color: red;">
            No hay categorias disponibles.
        </p>
    @endif

    <form action="{{ route('equipos.store') }}" method="POST">

        @csrf

        <label>Codigo:</label><br>
        <input type="text" name="codigo"
               value="{{ old('codigo') }}" required>

        <br><br>

        <label>Nombre:</label><br>
        <input type="text" name="nombre"
               value="{{ old('nombre') }}" required>

        <br><br>

        <label>Categoria:</label><br>

        <select name="categoria_id" required>

            <option value="">Seleccione una categoria</option>

            @foreach ($categorias as $categoria)

                <option value="{{ $categoria->id }}"
                    @selected(old('categoria_id') == $categoria->id)>

                    {{ $categoria->nombre }}

                </option>

            @endforeach

        </select>

        <br><br>

        <label>Estado:</label><br>
        <input type="text" name="estado"
                value="{{ old('estado', 'disponible') }}"
                maxlength="30" required>

        <br><br>

        <label>Version:</label><br>
        <input type="text" name="version"
               value="{{ old('version') }}">

        <br><br>

        <button type="submit"
                @disabled($categorias->isEmpty())>
            Guardar equipo
        </button>

    </form>

</body>
</html>

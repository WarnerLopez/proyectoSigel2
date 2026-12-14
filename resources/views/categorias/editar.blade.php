<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar categoria - SIGEL</title>
</head>
<body>

    <h1>Editar categoria</h1>

    <a href="{{ route('categorias.index') }}">Volver</a>

    @foreach($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach

    <form method="POST"
          action="{{ route('categorias.update', $categoria) }}">

        @csrf
        @method('PUT')

        <p>
            <label>Nombre:</label>

            <input type="text" name="nombre"
                   value="{{ old('nombre', $categoria->nombre) }}"
                   maxlength="100" required>
        </p>

        <p>
            <label>Dias maximos de prestamo:</label>

            <input type="number" name="dias_max_prestamo"
                   value="{{ old('dias_max_prestamo', $categoria->dias_max_prestamo) }}"
                   min="1" required>
        </p>

        <button type="submit">Actualizar categoria</button>

    </form>

</body>
</html>
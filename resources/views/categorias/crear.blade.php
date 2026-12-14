<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear categoria - SIGEL</title>
</head>
<body>

    <h1>Crear categoria</h1>

    <a href="{{ route('categorias.index') }}">Volver</a>

    @foreach($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach

    <form method="POST" action="{{ route('categorias.store') }}">

        @csrf

        <p>
            <label>Nombre:</label>

            <input type="text" name="nombre"
                   value="{{ old('nombre') }}"
                   maxlength="100" required>
        </p>

        <p>
            <label>Dias maximos de prestamo:</label>

            <input type="number" name="dias_max_prestamo"
                   value="{{ old('dias_max_prestamo', 7) }}"
                   min="1" required>
        </p>

        <button type="submit">Guardar categoria</button>

    </form>

</body>
</html>
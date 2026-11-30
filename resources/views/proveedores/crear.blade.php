<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <title>Registrar proveedor - SIGEL</title>
</head>
<body>

    <h1>Registrar proveedor</h1>

    <a href="{{ route('proveedores.index') }}">Regresar</a>

    <br><br>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('proveedores.store') }}" method="POST">

        @csrf

        <label>Nombre:</label><br>
        <input type="text" name="nombre"
               value="{{ old('nombre') }}" required>

        <br><br>

        <label>Telefono:</label><br>
        <input type="text" name="telefono"
               value="{{ old('telefono') }}">

        <br><br>

        <label>Correo:</label><br>
        <input type="email" name="correo"
               value="{{ old('correo') }}">

        <br><br>

        <label>Direccion:</label><br>
        <input type="text" name="direccion"
               value="{{ old('direccion') }}">

        <br><br>

        <label>Informacion general:</label><br>
        <textarea name="informacion_general"
                  rows="4" cols="40">{{ old('informacion_general') }}</textarea>

        <br><br>

        <button type="submit">Guardar proveedor</button>

    </form>

</body>
</html>

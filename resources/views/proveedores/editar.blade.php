<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <title>Editar proveedor - SIGEL</title>
</head>
<body>

    <h1>Editar proveedor</h1>

    <a href="{{ route('proveedores.index') }}">Regresar</a>

    <br><br>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('proveedores.update', $proveedor->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <label>Nombre:</label><br>
        <input type="text" name="nombre"
               value="{{ old('nombre', $proveedor->nombre) }}" required>

        <br><br>

        <label>Telefono:</label><br>
        <input type="text" name="telefono"
               value="{{ old('telefono', $proveedor->telefono) }}">

        <br><br>

        <label>Correo:</label><br>
        <input type="email" name="correo"
               value="{{ old('correo', $proveedor->correo) }}">

        <br><br>

        <label>Direccion:</label><br>
        <input type="text" name="direccion"
               value="{{ old('direccion', $proveedor->direccion) }}">

        <br><br>

        <label>Informacion general:</label><br>
        <textarea name="informacion_general"
                  rows="4" cols="40">{{ old('informacion_general', $proveedor->informacion_general) }}</textarea>

        <br><br>

        <button type="submit">Guardar cambios</button>

    </form>

</body>
</html>

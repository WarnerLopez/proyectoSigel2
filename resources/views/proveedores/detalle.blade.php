<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <title>Detalle del proveedor - SIGEL</title>
</head>
<body>

    <h1>Detalle del proveedor</h1>

    <p>ID: {{ $proveedor->id }}</p>

    <p>Nombre: {{ $proveedor->nombre }}</p>

    <p>Telefono: {{ $proveedor->telefono }}</p>

    <p>Correo: {{ $proveedor->correo }}</p>

    <p>Direccion: {{ $proveedor->direccion }}</p>

    <p>Informacion general: {{ $proveedor->informacion_general }}</p>

    <a href="{{ route('proveedores.edit', $proveedor->id) }}">
        Editar
    </a>

    <a href="{{ route('proveedores.index') }}">
        Regresar
    </a>

</body>
</html>

<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <title>Detalle del equipo - SIGEL</title>
</head>
<body>

    <h1>Detalle del equipo</h1>

    <p>ID: {{ $equipo->id }}</p>

    <p>Codigo: {{ $equipo->codigo }}</p>

    <p>Nombre: {{ $equipo->nombre }}</p>

    <p>Categoria: {{ $equipo->categoria_id }}</p>

    <p>Estado: {{ $equipo->estado }}</p>

    <p>Version: {{ $equipo->version }}</p>

    <a href="{{ route('equipos.edit', $equipo->id) }}">
        Editar
    </a>

    <a href="{{ route('equipos.index') }}">
        Regresar
    </a>

</body>
</html>

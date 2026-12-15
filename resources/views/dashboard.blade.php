<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - SIGEL</title>
</head>
<body>
    @can('gestionar-usuarios')
        <a href="{{ route('usuarios.index') }}">
            Gestion de usuarios
        </a>
    @endcan
    @can('gestionar-categorias')
        <a href="{{ route('categorias.index') }}">
            Gestion de categorias
        </a>
    @endcan
    
    @can('gestionar-prestamos')
    <a href="{{ route('prestamos.index') }}">
        Gestion de prestamos
    </a>
@endcan
    <h1>Panel principal de SIGEL</h1>


    <p>Bienvenido, {{ auth()->user()->nombre }}</p>

    <p>Rol: {{ auth()->user()->rol->nombre }}</p>

    <form action="{{ route('logout') }}" method="POST">
        @csrf

        <button type="submit">Cerrar sesión</button>
    </form>

</body>
</html>
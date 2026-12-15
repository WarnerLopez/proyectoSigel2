<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <title>Dashboard - SIGEL</title>
</head>
<body>

    <h1>Panel principal de SIGEL</h1>

    <p>Bienvenido, {{ auth()->user()->nombre }}</p>

    <p>Rol: {{ auth()->user()->rol->nombre }}</p>

    <h2>Menu principal</h2>

    @can('gestionar-usuarios')
        <p>
            <a href="{{ route('usuarios.index') }}">
                Gestion de usuarios
            </a>
        </p>
    @endcan

    @can('gestionar-categorias')
        <p>
            <a href="{{ route('categorias.index') }}">
                Gestion de categorias
            </a>
        </p>
    @endcan

    @can('consultar-equipos')
        <p>
            <a href="{{ route('equipos.index') }}">
                Gestion de equipos
            </a>
        </p>
    @endcan

    @can('gestionar-proveedores')
        <p>
            <a href="{{ route('proveedores.index') }}">
                Gestion de proveedores
            </a>
        </p>
    @endcan

    @can('gestionar-prestamos')
        <p>
            <a href="{{ route('prestamos.index') }}">
                Gestion de prestamos
            </a>
        </p>
    @endcan

    @can('gestionar-devoluciones')
        <p>
            <a href="{{ route('devoluciones.index') }}">
                Gestion de devoluciones
            </a>
        </p>
    @endcan

    @can('consultar-equipos')
        <p>
            <a href="{{ route('calendario.index') }}">
                Calendario de disponibilidad
            </a>
        </p>
    @endcan

    @can('consultar-reporte-reservas')
        <p>
            <a href="{{ route('reportes.reservas') }}">
                Reporte de reservas por usuario
            </a>
        </p>
    @endcan

    @can('consultar-reportes')
        <p>
            <a href="{{ route('reportes.uso') }}">
                Reporte de dispositivos de mayor uso
            </a>
        </p>
    @endcan

    <br>

    <form action="{{ route('logout') }}" method="POST">
        @csrf

        <button type="submit">Cerrar sesion</button>
    </form>

</body>
</html>

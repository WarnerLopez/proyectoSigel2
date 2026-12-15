
@extends('layouts.app')

@section('titulo', 'Equipos - SIGEL')

@section('contenido')

<div class="encabezado">

    <h1>Gestión de equipos</h1>

    <p class="text-muted">
        Consulta y administración de equipos registrados.
    </p>

</div>

@if (session('mensaje'))

    <div class="alert alert-success">
        {{ session('mensaje') }}
    </div>

@endif

@if ($errors->any())

    <div class="alert alert-danger">

        <ul class="mb-0">

            @foreach ($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

@endif

<div class="mb-3">

    <a href="{{ route('dashboard') }}"
       class="btn btn-secondary">

        Regresar

    </a>

    @can('gestionar-equipos')

        <a href="{{ route('equipos.create') }}"
           class="btn btn-primary">

            Registrar equipo

        </a>

    @endcan

</div>

<div class="card shadow-sm">

    <div class="card-body">

        <x-preferencias-paginacion />


            <table class="table table-bordered table-striped table-hover">

                <thead class="table-dark">

                    <tr>

                        <th>ID</th>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Estado</th>
                        <th>Versión</th>
                        <th>Acciones</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse ($equipos as $equipo)

                        <tr>

                            <td>{{ $equipo->id }}</td>

                            <td>{{ $equipo->codigo }}</td>

                            <td>{{ $equipo->nombre }}</td>

                            <td>
                                {{ $equipo->categoria->nombre ?? 'Sin categoría' }}
                            </td>

                            <td>

                                @if ($equipo->estado === 'disponible')

                                    <span class="badge bg-success">
                                        Disponible
                                    </span>

                                @elseif ($equipo->estado === 'mantenimiento')

                                    <span class="badge bg-warning text-dark">
                                        Mantenimiento
                                    </span>

                                @else

                                    <span class="badge bg-danger">
                                        {{ ucfirst(str_replace('_', ' ', $equipo->estado)) }}
                                    </span>

                                @endif

                            </td>

                            <td>{{ $equipo->version }}</td>

                            <td>

                                <div class="d-flex flex-wrap gap-2">

                                    <a href="{{ route('equipos.show', $equipo->id) }}"
                                       class="btn btn-info btn-sm">

                                        Ver

                                    </a>

                                    @can('gestionar-equipos')

                                        <a href="{{ route('equipos.edit', $equipo->id) }}"
                                           class="btn btn-warning btn-sm">

                                            Editar

                                        </a>

                                        <form action="{{ route('equipos.destroy', $equipo->id) }}"
                                              method="POST">

                                            @csrf

                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('¿Desea eliminar este equipo?')">

                                                Eliminar

                                            </button>

                                        </form>

                                    @endcan

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7" class="text-center">

                                No hay equipos registrados.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <p class="text-muted">

            Total de equipos: {{ $equipos->total() }}

        </p>

        {{ $equipos->links('pagination::bootstrap-5') }}

    </div>

</div>

@endsection

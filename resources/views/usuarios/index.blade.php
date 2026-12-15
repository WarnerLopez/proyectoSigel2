
@extends('layouts.app')

@section('titulo', 'Gestion de usuarios - SIGEL')

@section('contenido')

<div class="encabezado">

    <h1>Gestión de usuarios</h1>

    <p class="text-muted">
        Administración de los usuarios del sistema.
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

    <a href="{{ route('usuarios.create') }}"
       class="btn btn-primary">
        Crear usuario
    </a>

</div>

<div class="card shadow-sm">

    <div class="card-body">

        <form method="GET"
              action="{{ route('usuarios.index') }}"
              class="row g-2 mb-4">

            <div class="col-md-5">

                <input type="text"
                       name="busqueda"
                       class="form-control"
                       value="{{ $busqueda }}"
                       placeholder="Buscar por nombre o correo">

            </div>

            <div class="col-auto">

                <button type="submit" class="btn btn-primary">
                    Buscar
                </button>

                <a href="{{ route('usuarios.index') }}"
                   class="btn btn-outline-secondary">
                    Limpiar
                </a>

            </div>

        </form>

        <x-preferencias-paginacion />

        <div class="table-responsive">

            <table class="table table-bordered table-striped table-hover">

                <thead class="table-dark">

                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Rol</th>
                        <th>Categoría</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($usuarios as $usuario)

                        <tr>

                            <td>{{ $usuario->id }}</td>

                            <td>{{ $usuario->nombre }}</td>

                            <td>{{ $usuario->correo }}</td>

                            <td>{{ ucfirst($usuario->rol->nombre) }}</td>

                            <td>
                                {{ $usuario->categoria->nombre ?? 'Sin categoría' }}
                            </td>

                            <td>

                                @if ($usuario->activo)

                                    <span class="badge bg-success">
                                        Activo
                                    </span>

                                @else

                                    <span class="badge bg-danger">
                                        Inactivo
                                    </span>

                                @endif

                            </td>

                            <td>

                                <div class="d-flex flex-wrap gap-2">

                                    <a href="{{ route('usuarios.edit', $usuario) }}"
                                       class="btn btn-warning btn-sm">
                                        Editar
                                    </a>

                                    @if ($usuario->id != auth()->id())

                                        <form method="POST"
                                              action="{{ route('usuarios.destroy', $usuario) }}"
                                              onsubmit="return confirm('¿Desea eliminar este usuario?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm">
                                                Eliminar
                                            </button>

                                        </form>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center">
                                No se encontraron usuarios.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <p class="text-muted">
            Total de usuarios: {{ $usuarios->total() }}
        </p>

        {{ $usuarios->links('pagination::bootstrap-5') }}

    </div>

</div>

@endsection


@extends('layouts.app')

@section('titulo', 'Gestion de categorias - SIGEL')

@section('contenido')

<div class="encabezado">
    <h1>Gestión de categorías</h1>
    <p class="text-muted">
        Administración de las categorías de equipos.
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

    <a href="{{ route('categorias.create') }}"
       class="btn btn-primary">
        Crear categoría
    </a>

</div>

<div class="card shadow-sm">

    <div class="card-body">

        <form method="GET"
              action="{{ route('categorias.index') }}"
              class="row g-2 mb-4">

            <div class="col-md-5">

                <input type="text"
                       name="busqueda"
                       class="form-control"
                       value="{{ $busqueda }}"
                       placeholder="Buscar categoría">

            </div>

            <div class="col-auto">

                <button type="submit" class="btn btn-primary">
                    Buscar
                </button>

                <a href="{{ route('categorias.index') }}"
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
                        <th>Días máximos de préstamo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($categorias as $categoria)

                        <tr>

                            <td>{{ $categoria->id }}</td>

                            <td>{{ $categoria->nombre }}</td>

                            <td>{{ $categoria->dias_max_prestamo }}</td>

                            <td>

                                <div class="d-flex flex-wrap gap-2">

                                    <a href="{{ route('categorias.edit', $categoria) }}"
                                       class="btn btn-warning btn-sm">
                                        Editar
                                    </a>

                                    <form method="POST"
                                          action="{{ route('categorias.destroy', $categoria) }}"
                                          onsubmit="return confirm('¿Desea eliminar esta categoría?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm">
                                            Eliminar
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="text-center">
                                No se encontraron categorías.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <p class="text-muted">
            Total de categorías: {{ $categorias->total() }}
        </p>

        {{ $categorias->links('pagination::bootstrap-5') }}

    </div>

</div>

@endsection

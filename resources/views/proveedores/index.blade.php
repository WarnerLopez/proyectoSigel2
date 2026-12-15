
@extends('layouts.app')

@section('titulo', 'Proveedores - SIGEL')

@section('contenido')

<div class="encabezado">
    <h1>Gestión de proveedores</h1>

    <p class="text-muted">
        Consulta y administración de proveedores registrados.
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

    <a href="{{ route('proveedores.create') }}"
       class="btn btn-primary">
        Registrar proveedor
    </a>

</div>

<div class="card shadow-sm">

    <div class="card-body">

        <x-preferencias-paginacion />

        <div class="table-responsive">

            <table class="table table-bordered table-striped table-hover">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Teléfono</th>
                        <th>Correo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($proveedores as $proveedor)

                        <tr>

                            <td>{{ $proveedor->id }}</td>
                            <td>{{ $proveedor->nombre }}</td>
                            <td>{{ $proveedor->telefono }}</td>
                            <td>{{ $proveedor->correo }}</td>

                            <td>

                                <div class="d-flex flex-wrap gap-2">

                                    <a href="{{ route('proveedores.show', $proveedor->id) }}"
                                       class="btn btn-info btn-sm">
                                        Ver
                                    </a>

                                    <a href="{{ route('proveedores.edit', $proveedor->id) }}"
                                       class="btn btn-warning btn-sm">
                                        Editar
                                    </a>

                                    <form action="{{ route('proveedores.destroy', $proveedor->id) }}"
                                          method="POST">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('¿Desea eliminar este proveedor?')">
                                            Eliminar
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center">
                                No hay proveedores registrados.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <p class="text-muted">
            Total de proveedores: {{ $proveedores->total() }}
        </p>

        {{ $proveedores->links('pagination::bootstrap-5') }}

    </div>

</div>

@endsection

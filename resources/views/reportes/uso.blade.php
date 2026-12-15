
@extends('layouts.app')

@section('titulo', 'Reporte de mayor uso - SIGEL')

@section('contenido')

<div class="encabezado">

    <h1>Reporte de dispositivos de mayor uso</h1>

    <p class="text-muted">
        Consulte los equipos con mayor cantidad de solicitudes.
    </p>

</div>

<a href="{{ route('dashboard') }}"
   class="btn btn-secondary mb-3">
    Regresar
</a>

@if ($errors->any())

    <div class="alert alert-danger">

        <ul class="mb-0">

            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach

        </ul>

    </div>

@endif

<div class="card shadow-sm mb-4">

    <div class="card-header">
        <strong>Filtros de búsqueda</strong>
    </div>

    <div class="card-body">

        <form action="{{ route('reportes.uso') }}"
              method="GET"
              class="row g-3 align-items-end">

            <div class="col-md-4">

                <label for="fecha_inicio" class="form-label">
                    Fecha inicial
                </label>

                <input type="date"
                       name="fecha_inicio"
                       id="fecha_inicio"
                       class="form-control"
                       value="{{ request('fecha_inicio') }}">

            </div>

            <div class="col-md-4">

                <label for="fecha_fin" class="form-label">
                    Fecha final
                </label>

                <input type="date"
                       name="fecha_fin"
                       id="fecha_fin"
                       class="form-control"
                       value="{{ request('fecha_fin') }}">

            </div>

            <div class="col-auto">

                <button type="submit" class="btn btn-primary">
                    Buscar
                </button>

                <a href="{{ route('reportes.uso') }}"
                   class="btn btn-outline-secondary">

                    Limpiar filtros

                </a>

            </div>

        </form>

    </div>

</div>

<div class="card shadow-sm">

    <div class="card-header">
        <strong>Resultados del reporte</strong>
    </div>

    <div class="card-body">

        <x-preferencias-paginacion />

        <div class="table-responsive">

            <table class="table table-bordered table-striped table-hover">

                <thead class="table-dark">

                    <tr>
                        <th>Código</th>
                        <th>Equipo</th>
                        <th>Categoría</th>
                        <th>Cantidad de solicitudes</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($equipos as $equipo)

                        <tr>

                            <td>{{ $equipo->codigo }}</td>

                            <td>{{ $equipo->nombre }}</td>

                            <td>{{ $equipo->categoria }}</td>

                            <td class="text-center">

                                <span class="badge bg-primary">

                                    {{ $equipo->cantidad }}

                                </span>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="text-center">
                                No se encontraron solicitudes.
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

        <hr>

        <div class="d-flex flex-wrap gap-2">

            <a href="{{ route('reportes.uso.csv', request()->only([
                'fecha_inicio',
                'fecha_fin'
            ])) }}"
               class="btn btn-success">

                Exportar CSV

            </a>

            <a href="{{ route('reportes.uso.imprimir', request()->only([
                'fecha_inicio',
                'fecha_fin'
            ])) }}"
               class="btn btn-dark">

                Imprimir reporte

            </a>

        </div>

    </div>

</div>

@endsection


@extends('layouts.app')

@section('titulo', 'Reporte de reservas - SIGEL')

@section('contenido')

<div class="encabezado">

    <h1>Reporte de reservas por usuario</h1>

    <p class="text-muted">
        Consulte los equipos reservados por los usuarios del sistema.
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

        <form action="{{ route('reportes.reservas') }}"
              method="GET"
              class="row g-3 align-items-end">

            <div class="col-md-4">

                <label for="usuario_id" class="form-label">
                    Usuario
                </label>

                <select name="usuario_id"
                        id="usuario_id"
                        class="form-select">

                    <option value="">
                        Todos los usuarios
                    </option>

                    @foreach ($usuarios as $usuario)

                        <option value="{{ $usuario->id }}"
                            @selected(request('usuario_id') == $usuario->id)>

                            {{ $usuario->nombre }}

                        </option>

                    @endforeach

                </select>

            </div>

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

            <div class="col-12">

                <button type="submit" class="btn btn-primary">
                    Buscar
                </button>

                <a href="{{ route('reportes.reservas') }}"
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
                        <th>Préstamo</th>
                        <th>Usuario</th>
                        <th>Código</th>
                        <th>Equipo</th>
                        <th>Fecha de inicio</th>
                        <th>Fecha prevista</th>
                        <th>Estado</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($reservas as $reserva)

                        <tr>

                            <td>{{ $reserva->id }}</td>
                            <td>{{ $reserva->usuario }}</td>
                            <td>{{ $reserva->codigo }}</td>
                            <td>{{ $reserva->equipo }}</td>
                            <td>{{ $reserva->fecha_inicio }}</td>
                            <td>{{ $reserva->fecha_fin_prevista }}</td>

                            <td>

                                @if ($reserva->estado === 'solicitado')

                                    <span class="badge bg-secondary">
                                        Solicitado
                                    </span>

                                @elseif ($reserva->estado === 'aprobado')

                                    <span class="badge bg-primary">
                                        Aprobado
                                    </span>

                                @elseif ($reserva->estado === 'entregado')

                                    <span class="badge bg-warning text-dark">
                                        Entregado
                                    </span>

                                @elseif ($reserva->estado === 'devuelto')

                                    <span class="badge bg-success">
                                        Devuelto
                                    </span>

                                @elseif ($reserva->estado === 'cancelado')

                                    <span class="badge bg-danger">
                                        Cancelado
                                    </span>

                                @else

                                    {{ $reserva->estado }}

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center">
                                No se encontraron reservas.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <p class="text-muted">

            Total de registros: {{ $reservas->total() }}

        </p>

        {{ $reservas->links('pagination::bootstrap-5') }}

        <hr>

        <div class="d-flex flex-wrap gap-2">

            <a href="{{ route('reportes.reservas.csv', request()->only([
                'usuario_id',
                'fecha_inicio',
                'fecha_fin'
            ])) }}"
               class="btn btn-success">

                Exportar CSV

            </a>

            <a href="{{ route('reportes.reservas.imprimir', request()->only([
                'usuario_id',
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

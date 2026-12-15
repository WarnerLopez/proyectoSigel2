
@extends('layouts.app')

@section('titulo', 'Gestion de prestamos - SIGEL')

@section('contenido')

<div class="encabezado">

    <h1>Gestión de préstamos</h1>

    <p class="text-muted">
        Consulta y administración de préstamos de equipos.
    </p>

</div>

@if (session('mensaje'))

    <div class="alert alert-success">
        {{ session('mensaje') }}
    </div>

@endif

<div class="mb-3">

    <a href="{{ route('dashboard') }}"
       class="btn btn-secondary">
        Regresar
    </a>

    <a href="{{ route('prestamos.create') }}"
       class="btn btn-primary">
        Nuevo préstamo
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
                        <th>Usuario</th>
                        <th>Equipos</th>
                        <th>Fecha de inicio</th>
                        <th>Fecha final prevista</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($prestamos as $prestamo)

                        <tr>

                            <td>{{ $prestamo->id }}</td>

                            <td>{{ $prestamo->usuario->nombre }}</td>

                            <td>

                                @foreach ($prestamo->detalles as $detalle)

                                    {{ $detalle->equipo->nombre ?? 'Equipo eliminado' }}

                                    <br>

                                @endforeach

                            </td>

                            <td>{{ $prestamo->fecha_inicio }}</td>

                            <td>{{ $prestamo->fecha_fin_prevista }}</td>

                            <td>

                                @if ($prestamo->estado === 'solicitado')

                                    <span class="badge bg-secondary">
                                        Solicitado
                                    </span>

                                @elseif ($prestamo->estado === 'aprobado')

                                    <span class="badge bg-primary">
                                        Aprobado
                                    </span>

                                @elseif ($prestamo->estado === 'entregado')

                                    <span class="badge bg-warning text-dark">
                                        Entregado
                                    </span>

                                @elseif ($prestamo->estado === 'devuelto')

                                    <span class="badge bg-success">
                                        Devuelto
                                    </span>

                                @elseif ($prestamo->estado === 'cancelado')

                                    <span class="badge bg-danger">
                                        Cancelado
                                    </span>

                                @else

                                    {{ $prestamo->estado }}

                                @endif

                            </td>

                            <td>

                                <a href="{{ route('prestamos.show', $prestamo) }}"
                                   class="btn btn-info btn-sm">
                                    Ver detalle
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center">
                                No hay préstamos registrados.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <p class="text-muted">
            Total de préstamos: {{ $prestamos->total() }}
        </p>

        {{ $prestamos->links('pagination::bootstrap-5') }}

    </div>

</div>

@endsection

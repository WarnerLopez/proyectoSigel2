
@extends('layouts.app')

@section('titulo', 'Devoluciones - SIGEL')

@section('contenido')

<div class="encabezado">

    <h1>Devoluciones de préstamos</h1>

    <p class="text-muted">
        Consulte los préstamos pendientes de devolución.
    </p>

</div>

<a href="{{ route('dashboard') }}"
   class="btn btn-secondary mb-3">
    Regresar
</a>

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

<div class="card shadow-sm">

    <div class="card-body">

        <x-preferencias-paginacion />

        <div class="table-responsive">

            <table class="table table-bordered table-striped table-hover">

                <thead class="table-dark">

                    <tr>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Fecha de inicio</th>
                        <th>Fecha prevista</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($prestamos as $prestamo)

                        <tr>

                            <td>{{ $prestamo->id }}</td>

                            <td>
                                {{ $prestamo->usuario->nombre ?? 'Sin usuario' }}
                            </td>

                            <td>{{ $prestamo->fecha_inicio }}</td>

                            <td>{{ $prestamo->fecha_fin_prevista }}</td>

                            <td>

                                <span class="badge bg-warning text-dark">
                                    {{ ucfirst($prestamo->estado) }}
                                </span>

                            </td>

                            <td>

                                <a href="{{ route('devoluciones.show', $prestamo->id) }}"
                                   class="btn btn-info btn-sm">
                                    Ver detalle
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6" class="text-center">

                                No hay préstamos pendientes de devolución.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <p class="text-muted">
            Total de préstamos pendientes: {{ $prestamos->total() }}
        </p>

        {{ $prestamos->links('pagination::bootstrap-5') }}

    </div>

</div>

@endsection

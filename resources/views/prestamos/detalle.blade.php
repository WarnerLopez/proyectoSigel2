
@extends('layouts.app')

@section('titulo', 'Detalle del prestamo - SIGEL')

@section('contenido')

<div class="encabezado">

    <h1>Detalle del préstamo #{{ $prestamo->id }}</h1>

    <p class="text-muted">
        Consulte la información y el estado del préstamo.
    </p>

</div>

<a href="{{ route('prestamos.index') }}"
   class="btn btn-secondary mb-3">
    Volver a préstamos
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

<div class="card shadow-sm mb-4">

    <div class="card-header">
        <strong>Información general</strong>
    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-6">

                <p>
                    <strong>Usuario:</strong>
                    {{ $prestamo->usuario->nombre }}
                </p>

                <p>
                    <strong>Fecha de inicio:</strong>
                    {{ $prestamo->fecha_inicio }}
                </p>

            </div>

            <div class="col-md-6">

                <p>
                    <strong>Fecha final prevista:</strong>
                    {{ $prestamo->fecha_fin_prevista }}
                </p>

                <p>

                    <strong>Estado:</strong>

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

                </p>

            </div>

        </div>

        <hr>

        <p class="mb-0">

            <strong>Observaciones:</strong>

            {{ $prestamo->observaciones ?? 'Sin observaciones' }}

        </p>

    </div>

</div>

<div class="card shadow-sm mb-4">

    <div class="card-header">
        <strong>Equipos del préstamo</strong>
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-striped mb-0">

                <thead class="table-dark">

                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Fecha de devolución</th>
                    </tr>

                </thead>

                <tbody>

                    @foreach ($prestamo->detalles as $detalle)

                        <tr>

                            <td>
                                {{ $detalle->equipo->codigo ?? 'No disponible' }}
                            </td>

                            <td>
                                {{ $detalle->equipo->nombre ?? 'Equipo eliminado' }}
                            </td>

                            <td>
                                {{ $detalle->fecha_devolucion ?? 'Pendiente' }}
                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

<div class="card shadow-sm mb-4">

    <div class="card-header">
        <strong>Cambiar estado</strong>
    </div>

    <div class="card-body">

        @if (in_array($prestamo->estado, ['solicitado', 'aprobado']))

            <form action="{{ route('prestamos.estado', $prestamo) }}"
                  method="POST">

                @csrf
                @method('PATCH')

                <div class="row align-items-end g-3">

                    <div class="col-md-4">

                        <label for="estado" class="form-label">
                            Nuevo estado
                        </label>

                        <select name="estado"
                                id="estado"
                                class="form-select"
                                required>

                            @if ($prestamo->estado === 'solicitado')

                                <option value="aprobado">
                                    Aprobado
                                </option>

                            @endif

                            @if ($prestamo->estado === 'aprobado')

                                <option value="entregado">
                                    Entregado
                                </option>

                            @endif

                            <option value="cancelado">
                                Cancelado
                            </option>

                        </select>

                    </div>

                    <div class="col-auto">

                        <button type="submit" class="btn btn-primary">
                            Actualizar estado
                        </button>

                    </div>

                </div>

            </form>

        @else

            <div class="alert alert-info mb-0">

                No hay cambios de estado disponibles desde esta pantalla.

            </div>

        @endif

    </div>

</div>

@endsection

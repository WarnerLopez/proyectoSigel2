
@extends('layouts.app')

@section('titulo', 'Detalle de devolucion - SIGEL')

@section('contenido')

<div class="encabezado">

    <h1>Detalle del préstamo #{{ $prestamo->id }}</h1>

    <p class="text-muted">
        Consulte la información y registre la devolución del equipo.
    </p>

</div>

<a href="{{ route('devoluciones.index') }}"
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

<div class="card shadow-sm mb-4">

    <div class="card-header">

        <strong>Información del préstamo</strong>

    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-6">

                <p>
                    <strong>ID:</strong>
                    {{ $prestamo->id }}
                </p>

                <p>
                    <strong>Usuario:</strong>
                    {{ $prestamo->usuario->nombre ?? 'Sin usuario' }}
                </p>

                <p>
                    <strong>Fecha de inicio:</strong>
                    {{ $prestamo->fecha_inicio }}
                </p>

            </div>

            <div class="col-md-6">

                <p>
                    <strong>Fecha prevista:</strong>
                    {{ $prestamo->fecha_fin_prevista }}
                </p>

                <p>

                    <strong>Estado:</strong>

                    @if ($prestamo->estado === 'devuelto')

                        <span class="badge bg-success">
                            Devuelto
                        </span>

                    @elseif ($prestamo->estado === 'entregado')

                        <span class="badge bg-warning text-dark">
                            Entregado
                        </span>

                    @else

                        {{ ucfirst($prestamo->estado) }}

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

@if ($prestamo->estado === 'devuelto')

    @if ($prestamo->dias_mora > 0)

        <div class="alert alert-warning">

            <strong>Días de mora:</strong>
            {{ $prestamo->dias_mora }}

            <p class="mb-0">
                El préstamo fue devuelto después de la fecha prevista.
            </p>

        </div>

    @else

        <div class="alert alert-success">

            <strong>Días de mora:</strong>
            {{ $prestamo->dias_mora }}

            <p class="mb-0">
                La devolución se realizó a tiempo.
            </p>

        </div>

    @endif

@endif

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
                        <th>Equipo</th>
                        <th>Fecha de devolución</th>
                    </tr>

                </thead>

                <tbody>

                    @foreach ($prestamo->detalles as $detalle)

                        <tr>

                            <td>
                                {{ $detalle->equipo?->codigo }}
                            </td>

                            <td>
                                {{ $detalle->equipo?->nombre }}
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

@if ($prestamo->estado === 'entregado')

    <div class="card shadow-sm">

        <div class="card-body">

            <h5>Registrar devolución</h5>

            <p class="text-muted">
                Confirme la devolución de los equipos del préstamo.
            </p>

            <form action="{{ route('devoluciones.devolver', $prestamo->id) }}"
                  method="POST">

                @csrf

                <button type="submit"
                        class="btn btn-success"
                        onclick="return confirm('¿Desea registrar la devolución?')">

                    Registrar devolución

                </button>

            </form>

        </div>

    </div>

@endif

@endsection

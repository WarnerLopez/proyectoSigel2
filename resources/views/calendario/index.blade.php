
@extends('layouts.app')

@section('titulo', 'Calendario de disponibilidad - SIGEL')

@section('contenido')

<div class="encabezado">

    <h1>Calendario de disponibilidad</h1>

    <p class="text-muted">
        Consulte la disponibilidad semanal de los equipos.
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

        <strong>Consultar disponibilidad</strong>

    </div>

    <div class="card-body">

        <form method="GET"
              action="{{ route('calendario.index') }}"
              class="row g-3 align-items-end">

            <div class="col-md-4">

                <label for="fecha" class="form-label">
                    Fecha
                </label>

                <input type="date"
                       name="fecha"
                       id="fecha"
                       class="form-control"
                       value="{{ $fecha }}">

            </div>

            <div class="col-md-4">

                <label for="categoria_id" class="form-label">
                    Categoría
                </label>

                <select name="categoria_id"
                        id="categoria_id"
                        class="form-select">

                    <option value="">
                        Todas las permitidas
                    </option>

                    @foreach ($categorias as $categoria)

                        <option value="{{ $categoria->id }}"
                            @selected($categoriaId == $categoria->id)>

                            {{ $categoria->nombre }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-auto">

                <button type="submit" class="btn btn-primary">
                    Consultar
                </button>

            </div>

        </form>

    </div>

</div>

<div class="card shadow-sm">

    <div class="card-body">

        <h5 class="text-center mb-4">

            Semana del {{ $semana['inicio']->format('d/m/Y') }}

            al {{ $semana['dias'][6]->format('d/m/Y') }}

        </h5>

        <div class="d-flex justify-content-between flex-wrap gap-2 mb-4">

            <a href="{{ route('calendario.index', [
                'fecha' => $semana['inicio']->copy()->subWeek()->format('Y-m-d'),
                'categoria_id' => $categoriaId
            ]) }}"
               class="btn btn-outline-primary">

                Semana anterior

            </a>

            <a href="{{ route('calendario.index', [
                'fecha' => $semana['fin']->format('Y-m-d'),
                'categoria_id' => $categoriaId
            ]) }}"
               class="btn btn-outline-primary">

                Semana siguiente

            </a>

        </div>

        <x-calendario-semanal
            :semana="$semana"
            :matriz="$matriz"
        />

    </div>

</div>

@endsection

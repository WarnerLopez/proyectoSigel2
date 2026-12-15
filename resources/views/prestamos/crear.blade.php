
@extends('layouts.app')

@section('titulo', 'Nuevo prestamo - SIGEL')

@section('contenido')

<div class="encabezado">

    <h1>Registrar préstamo</h1>

    <p class="text-muted">
        Seleccione las fechas y los equipos que desea solicitar.
    </p>

</div>

<div class="mb-3">

    <a href="{{ route('prestamos.index') }}"
       class="btn btn-secondary">
        Volver a préstamos
    </a>

    <a href="{{ route('calendario.index') }}"
       class="btn btn-outline-primary">
        Volver al calendario
    </a>

</div>

<div class="row">

    <div class="col-md-10 col-lg-8">

        <div class="card shadow-sm">

            <div class="card-body">

                @if ($errors->any())

                    <div class="alert alert-danger">

                        <ul class="mb-0">

                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach

                        </ul>

                    </div>

                @endif

                <form action="{{ route('prestamos.store') }}"
                      method="POST">

                    @csrf

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label for="fecha_inicio" class="form-label">
                                Fecha de inicio
                            </label>

                            <input type="datetime-local"
                                   id="fecha_inicio"
                                   name="fecha_inicio"
                                   class="form-control"
                                   value="{{ old('fecha_inicio', $fechaInicio) }}"
                                   required>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label for="fecha_fin_prevista" class="form-label">
                                Fecha final prevista
                            </label>

                            <input type="datetime-local"
                                   id="fecha_fin_prevista"
                                   name="fecha_fin_prevista"
                                   class="form-control"
                                   value="{{ old('fecha_fin_prevista') }}"
                                   required>

                        </div>

                    </div>

                    <hr>

                    <h5 class="mb-3">Seleccionar equipos</h5>

                    <div class="border rounded p-3 mb-3">

                        @forelse ($equipos as $equipo)

                            <div class="form-check mb-2">

                                <input type="checkbox"
                                       class="form-check-input"
                                       id="equipo_{{ $equipo->id }}"
                                       name="equipos[]"
                                       value="{{ $equipo->id }}"
                                       @checked(in_array(
                                           $equipo->id,
                                           (array) old(
                                               'equipos',
                                               session()->hasOldInput()
                                                   ? []
                                                   : [$equipoSeleccionado]
                                           )
                                       ))>

                                <label class="form-check-label"
                                       for="equipo_{{ $equipo->id }}">

                                    {{ $equipo->codigo }} -
                                    {{ $equipo->nombre }} -
                                    {{ $equipo->categoria->nombre }}

                                </label>

                            </div>

                        @empty

                            <div class="alert alert-warning mb-0">

                                No hay equipos habilitados para solicitar.

                            </div>

                        @endforelse

                    </div>

                    <div class="mb-3">

                        <label for="observaciones" class="form-label">
                            Observaciones
                        </label>

                        <textarea id="observaciones"
                                  name="observaciones"
                                  class="form-control"
                                  rows="4"
                                  maxlength="2000">{{ old('observaciones') }}</textarea>

                    </div>

                    <button type="submit"
                            class="btn btn-primary"
                            @disabled($equipos->isEmpty())>

                        Registrar préstamo

                    </button>

                    <a href="{{ route('prestamos.index') }}"
                       class="btn btn-outline-secondary">
                        Cancelar
                    </a>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection

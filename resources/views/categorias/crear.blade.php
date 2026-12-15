
@extends('layouts.app')

@section('titulo', 'Crear categoria - SIGEL')

@section('contenido')

<div class="encabezado">
    <h1>Crear categoría</h1>
    <p class="text-muted">
        Registre una nueva categoría de equipos.
    </p>
</div>

<a href="{{ route('categorias.index') }}"
   class="btn btn-secondary mb-3">
    Regresar
</a>

<div class="row">

    <div class="col-md-8 col-lg-6">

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

                <form method="POST"
                      action="{{ route('categorias.store') }}">

                    @csrf

                    <div class="mb-3">

                        <label for="nombre" class="form-label">
                            Nombre
                        </label>

                        <input type="text"
                               id="nombre"
                               name="nombre"
                               class="form-control"
                               value="{{ old('nombre') }}"
                               maxlength="100"
                               required>

                    </div>

                    <div class="mb-3">

                        <label for="dias_max_prestamo" class="form-label">
                            Días máximos de préstamo
                        </label>

                        <input type="number"
                               id="dias_max_prestamo"
                               name="dias_max_prestamo"
                               class="form-control"
                               value="{{ old('dias_max_prestamo', 7) }}"
                               min="1"
                               required>

                    </div>

                    <button type="submit" class="btn btn-primary">
                        Guardar categoría
                    </button>

                    <a href="{{ route('categorias.index') }}"
                       class="btn btn-outline-secondary">
                        Cancelar
                    </a>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection

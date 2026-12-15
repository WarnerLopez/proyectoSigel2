
@extends('layouts.app')

@section('titulo', 'Registrar equipo - SIGEL')

@section('contenido')

<div class="encabezado">

    <h1>Registrar equipo</h1>

    <p class="text-muted">
        Complete la información del nuevo equipo.
    </p>

</div>

<a href="{{ route('equipos.index') }}"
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

                @if ($categorias->isEmpty())

                    <div class="alert alert-warning">
                        No hay categorías disponibles.
                    </div>

                @endif

                <form action="{{ route('equipos.store') }}"
                      method="POST">

                    @csrf

                    <div class="mb-3">

                        <label for="codigo" class="form-label">
                            Código
                        </label>

                        <input type="text"
                               id="codigo"
                               name="codigo"
                               class="form-control"
                               value="{{ old('codigo') }}"
                               maxlength="50"
                               required>

                    </div>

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

                        <label for="categoria_id" class="form-label">
                            Categoría
                        </label>

                        <select name="categoria_id"
                                id="categoria_id"
                                class="form-select"
                                required>

                            <option value="">
                                Seleccione una categoría
                            </option>

                            @foreach ($categorias as $categoria)

                                <option value="{{ $categoria->id }}"
                                    @selected(old('categoria_id') == $categoria->id)>

                                    {{ $categoria->nombre }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="mb-3">

                        <label for="estado" class="form-label">
                            Estado
                        </label>

                        <select name="estado"
                                id="estado"
                                class="form-select"
                                required>

                            <option value="disponible"
                                @selected(old('estado', 'disponible') == 'disponible')>
                                Disponible
                            </option>

                            <option value="mantenimiento"
                                @selected(old('estado') == 'mantenimiento')>
                                Mantenimiento
                            </option>

                            <option value="fuera_servicio"
                                @selected(old('estado') == 'fuera_servicio')>
                                Fuera de servicio
                            </option>

                        </select>

                    </div>

                    <div class="mb-3">

                        <label for="version" class="form-label">
                            Versión
                        </label>

                        <input type="text"
                               id="version"
                               name="version"
                               class="form-control"
                               value="{{ old('version') }}"
                               maxlength="50">

                    </div>

                    <button type="submit"
                            class="btn btn-primary"
                            @disabled($categorias->isEmpty())>

                        Guardar equipo

                    </button>

                    <a href="{{ route('equipos.index') }}"
                       class="btn btn-outline-secondary">

                        Cancelar

                    </a>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection


@extends('layouts.app')

@section('titulo', 'Editar usuario - SIGEL')

@section('contenido')

<div class="encabezado">

    <h1>Editar usuario</h1>

    <p class="text-muted">
        Modifique la información del usuario seleccionado.
    </p>

</div>

<a href="{{ route('usuarios.index') }}"
   class="btn btn-secondary mb-3">
    Regresar
</a>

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

                <form method="POST"
                      action="{{ route('usuarios.update', $usuario) }}">

                    @csrf
                    @method('PUT')

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label for="nombre" class="form-label">
                                Nombre
                            </label>

                            <input type="text"
                                   id="nombre"
                                   name="nombre"
                                   class="form-control"
                                   value="{{ old('nombre', $usuario->nombre) }}"
                                   required>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label for="correo" class="form-label">
                                Correo electrónico
                            </label>

                            <input type="email"
                                   id="correo"
                                   name="correo"
                                   class="form-control"
                                   value="{{ old('correo', $usuario->correo) }}"
                                   required>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label for="password" class="form-label">
                                Nueva contraseña
                            </label>

                            <input type="password"
                                   id="password"
                                   name="password"
                                   class="form-control">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label for="password_confirmation" class="form-label">
                                Confirmar contraseña
                            </label>

                            <input type="password"
                                   id="password_confirmation"
                                   name="password_confirmation"
                                   class="form-control">

                        </div>

                        <div class="col-12 mb-3">

                            <p class="text-muted small">
                                Deje la contraseña vacía si no desea cambiarla.
                            </p>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label for="rol_id" class="form-label">
                                Rol
                            </label>

                            <select name="rol_id"
                                    id="rol_id"
                                    class="form-select"
                                    required>

                                @foreach ($roles as $rol)

                                    <option value="{{ $rol->id }}"
                                        @selected(old('rol_id', $usuario->rol_id) == $rol->id)>
                                        {{ ucfirst($rol->nombre) }}
                                    </option>

                                @endforeach

                            </select>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label for="categoria_id" class="form-label">
                                Categoría
                            </label>

                            <select name="categoria_id"
                                    id="categoria_id"
                                    class="form-select">

                                <option value="">Sin categoría</option>

                                @foreach ($categorias as $categoria)

                                    <option value="{{ $categoria->id }}"
                                        @selected(old('categoria_id', $usuario->categoria_id) == $categoria->id)>
                                        {{ $categoria->nombre }}
                                    </option>

                                @endforeach

                            </select>

                            <div class="form-text">
                                La categoría es obligatoria para los operadores.
                            </div>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label for="activo" class="form-label">
                                Estado
                            </label>

                            <select name="activo"
                                    id="activo"
                                    class="form-select">

                                <option value="1"
                                    @selected(old('activo', $usuario->activo) == 1)>
                                    Activo
                                </option>

                                <option value="0"
                                    @selected(old('activo', $usuario->activo) == 0)>
                                    Inactivo
                                </option>

                            </select>

                        </div>

                    </div>

                    <hr>

                    <button type="submit" class="btn btn-primary">
                        Guardar cambios
                    </button>

                    <a href="{{ route('usuarios.index') }}"
                       class="btn btn-outline-secondary">
                        Cancelar
                    </a>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection

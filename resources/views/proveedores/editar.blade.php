
@extends('layouts.app')

@section('titulo', 'Editar proveedor - SIGEL')

@section('contenido')

<div class="encabezado">

    <h1>Editar proveedor</h1>

    <p class="text-muted">
        Modifique la información del proveedor seleccionado.
    </p>

</div>

<a href="{{ route('proveedores.index') }}"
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

                <form action="{{ route('proveedores.update', $proveedor->id) }}"
                      method="POST">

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
                                   value="{{ old('nombre', $proveedor->nombre) }}"
                                   required>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label for="telefono" class="form-label">
                                Teléfono
                            </label>

                            <input type="text"
                                   id="telefono"
                                   name="telefono"
                                   class="form-control"
                                   value="{{ old('telefono', $proveedor->telefono) }}">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label for="correo" class="form-label">
                                Correo electrónico
                            </label>

                            <input type="email"
                                   id="correo"
                                   name="correo"
                                   class="form-control"
                                   value="{{ old('correo', $proveedor->correo) }}">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label for="direccion" class="form-label">
                                Dirección
                            </label>

                            <input type="text"
                                   id="direccion"
                                   name="direccion"
                                   class="form-control"
                                   value="{{ old('direccion', $proveedor->direccion) }}">

                        </div>

                        <div class="col-12 mb-3">

                            <label for="informacion_general" class="form-label">
                                Información general
                            </label>

                            <textarea name="informacion_general"
                                      id="informacion_general"
                                      class="form-control"
                                      rows="4">{{ old('informacion_general', $proveedor->informacion_general) }}</textarea>

                        </div>

                    </div>

                    <hr>

                    <button type="submit" class="btn btn-primary">
                        Guardar cambios
                    </button>

                    <a href="{{ route('proveedores.index') }}"
                       class="btn btn-outline-secondary">
                        Cancelar
                    </a>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection

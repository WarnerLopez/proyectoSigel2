
@extends('layouts.app')

@section('titulo', 'Detalle del proveedor - SIGEL')

@section('contenido')

<div class="encabezado">

    <h1>Detalle del proveedor</h1>

    <p class="text-muted">
        Consulte la información del proveedor seleccionado.
    </p>

</div>

<div class="mb-3">

    <a href="{{ route('proveedores.index') }}"
       class="btn btn-secondary">
        Regresar
    </a>

    <a href="{{ route('proveedores.edit', $proveedor->id) }}"
       class="btn btn-warning">
        Editar proveedor
    </a>

</div>

<div class="card shadow-sm">

    <div class="card-header">

        <strong>Información del proveedor</strong>

    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-6">

                <p>
                    <strong>ID:</strong>
                    {{ $proveedor->id }}
                </p>

                <p>
                    <strong>Nombre:</strong>
                    {{ $proveedor->nombre }}
                </p>

                <p>
                    <strong>Teléfono:</strong>
                    {{ $proveedor->telefono ?? 'No registrado' }}
                </p>

            </div>

            <div class="col-md-6">

                <p>
                    <strong>Correo electrónico:</strong>
                    {{ $proveedor->correo ?? 'No registrado' }}
                </p>

                <p>
                    <strong>Dirección:</strong>
                    {{ $proveedor->direccion ?? 'No registrada' }}
                </p>

            </div>

        </div>

        <hr>

        <h5>Información general</h5>

        <p>
            {{ $proveedor->informacion_general ?? 'Sin información adicional' }}
        </p>

    </div>

</div>

@endsection


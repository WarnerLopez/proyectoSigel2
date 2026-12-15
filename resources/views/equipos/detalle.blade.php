
@extends('layouts.app')

@section('titulo', 'Detalle del equipo - SIGEL')

@section('contenido')

<div class="encabezado">

    <h1>Detalle del equipo</h1>

    <p class="text-muted">
        Información e imágenes del equipo seleccionado.
    </p>

</div>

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

<div class="mb-3">

    <a href="{{ route('equipos.index') }}"
       class="btn btn-secondary">

        Regresar

    </a>

    @can('gestionar-equipos')

        <a href="{{ route('equipos.edit', $equipo->id) }}"
           class="btn btn-warning">

            Editar equipo

        </a>

    @endcan

</div>

<div class="card shadow-sm mb-4">

    <div class="card-header">

        <strong>Información general</strong>

    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-6">

                <p>
                    <strong>ID:</strong>
                    {{ $equipo->id }}
                </p>

                <p>
                    <strong>Código:</strong>
                    {{ $equipo->codigo }}
                </p>

                <p>
                    <strong>Nombre:</strong>
                    {{ $equipo->nombre }}
                </p>

            </div>

            <div class="col-md-6">

                <p>
                    <strong>Categoría:</strong>
                    {{ $equipo->categoria->nombre ?? 'Sin categoría' }}
                </p>

                <p>

                    <strong>Estado:</strong>

                    @if ($equipo->estado === 'disponible')

                        <span class="badge bg-success">
                            Disponible
                        </span>

                    @elseif ($equipo->estado === 'mantenimiento')

                        <span class="badge bg-warning text-dark">
                            Mantenimiento
                        </span>

                    @else

                        <span class="badge bg-danger">
                            {{ ucfirst(str_replace('_', ' ', $equipo->estado)) }}
                        </span>

                    @endif

                </p>

                <p>
                    <strong>Versión:</strong>
                    {{ $equipo->version }}
                </p>

            </div>

        </div>

    </div>

</div>

<div class="card shadow-sm mb-4">

    <div class="card-header">

        <strong>Imágenes del equipo</strong>

    </div>

    <div class="card-body">

        <div class="row g-3">

            @forelse ($equipo->imagenes as $imagen)

                <div class="col-sm-6 col-md-4 col-lg-3">

                    <div class="card h-100">

                        <div class="card-body text-center">

                            <img src="{{ route('imagenes.show', $imagen->id) }}"
                                 class="img-fluid rounded mb-3"
                                 style="max-height: 200px;"
                                 alt="Imagen del equipo">

                            @can('gestionar-imagenes-equipos')

                                <form action="{{ route('imagenes.destroy', $imagen->id) }}"
                                      method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('¿Desea eliminar esta imagen?')">

                                        Eliminar imagen

                                    </button>

                                </form>

                            @endcan

                        </div>

                    </div>

                </div>

            @empty

                <p class="text-muted mb-0">
                    No hay imágenes registradas.
                </p>

            @endforelse

        </div>

    </div>

</div>

@can('gestionar-imagenes-equipos')

    <div class="card shadow-sm mb-4">

        <div class="card-header">

            <strong>Agregar imágenes</strong>

        </div>

        <div class="card-body">

            <form action="{{ route('imagenes.store', $equipo->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="mb-3">

                    <label for="imagenes" class="form-label">
                        Seleccione las imágenes
                    </label>

                    <input type="file"
                           id="imagenes"
                           name="imagenes[]"
                           class="form-control"
                           accept=".jpg,.jpeg,.png,.webp"
                           multiple
                           required>

                    <div class="form-text">

                        Formatos permitidos: JPG, JPEG, PNG y WEBP.
                        Tamaño máximo: 2 MB por imagen.

                    </div>

                </div>

                <button type="submit" class="btn btn-primary">

                    Guardar imágenes

                </button>

            </form>

        </div>

    </div>

@endcan


<div class="card shadow-sm mt-4">

    <div class="card-header">
        <strong>Equipos consultados recientemente</strong>
    </div>

    <div class="card-body">

        @forelse ($equiposRecientes as $reciente)

            <a href="{{ route('equipos.show', $reciente->id) }}"
               class="btn btn-outline-primary btn-sm m-1">

                {{ $reciente->codigo }} -
                {{ $reciente->nombre }}

            </a>

        @empty

            <p class="text-muted">
                No hay equipos recientes.
            </p>

        @endforelse

    </div>

</div>


@endsection


@extends('layouts.app')

@section('titulo', 'Dashboard - SIGEL')

@section('contenido')

<div class="encabezado">

    <h1>Panel principal de SIGEL</h1>

    <p>
        Sistema de Gestion de Prestamos de Equipos
    </p>

    <p>

        Bienvenido:

        <strong>{{ auth()->user()->nombre }}</strong>

        |

        Rol:

        <strong>{{ auth()->user()->rol->nombre }}</strong>

    </p>

</div>

<hr>

<h3 class="mb-4">Menu principal</h3>

<div class="row g-4">

    @can('gestionar-usuarios')

        <div class="col-md-6 col-lg-4">

            <div class="card tarjeta-menu shadow-sm">

                <div class="card-body">

                    <h4>Usuarios</h4>

                    <p>Crear y administrar usuarios del sistema.</p>

                    <a href="{{ route('usuarios.index') }}"
                       class="btn btn-primary">

                        Ingresar

                    </a>

                </div>

            </div>

        </div>

    @endcan

    @can('gestionar-categorias')

        <div class="col-md-6 col-lg-4">

            <div class="card tarjeta-menu shadow-sm">

                <div class="card-body">

                    <h4>Categorias</h4>

                    <p>Administrar las categorias de equipos.</p>

                    <a href="{{ route('categorias.index') }}"
                       class="btn btn-primary">

                        Ingresar

                    </a>

                </div>

            </div>

        </div>

    @endcan

    @can('consultar-equipos')

        <div class="col-md-6 col-lg-4">

            <div class="card tarjeta-menu shadow-sm">

                <div class="card-body">

                    <h4>Equipos</h4>

                    <p>Consultar y gestionar equipos del sistema.</p>

                    <a href="{{ route('equipos.index') }}"
                       class="btn btn-primary">

                        Ingresar

                    </a>

                </div>

            </div>

        </div>

    @endcan

    @can('gestionar-proveedores')

        <div class="col-md-6 col-lg-4">

            <div class="card tarjeta-menu shadow-sm">

                <div class="card-body">

                    <h4>Proveedores</h4>

                    <p>Administrar informacion de proveedores.</p>

                    <a href="{{ route('proveedores.index') }}"
                       class="btn btn-primary">

                        Ingresar

                    </a>

                </div>

            </div>

        </div>

    @endcan

    @can('gestionar-prestamos')

        <div class="col-md-6 col-lg-4">

            <div class="card tarjeta-menu shadow-sm">

                <div class="card-body">

                    <h4>Prestamos</h4>

                    <p>Registrar y gestionar prestamos de equipos.</p>

                    <a href="{{ route('prestamos.index') }}"
                       class="btn btn-primary">

                        Ingresar

                    </a>

                </div>

            </div>

        </div>

    @endcan

    @can('gestionar-devoluciones')

        <div class="col-md-6 col-lg-4">

            <div class="card tarjeta-menu shadow-sm">

                <div class="card-body">

                    <h4>Devoluciones</h4>

                    <p>Registrar devoluciones y consultar la mora.</p>

                    <a href="{{ route('devoluciones.index') }}"
                       class="btn btn-primary">

                        Ingresar

                    </a>

                </div>

            </div>

        </div>

    @endcan

    @can('consultar-equipos')

        <div class="col-md-6 col-lg-4">

            <div class="card tarjeta-menu shadow-sm">

                <div class="card-body">

                    <h4>Calendario</h4>

                    <p>Consultar la disponibilidad de los equipos.</p>

                    <a href="{{ route('calendario.index') }}"
                       class="btn btn-primary">

                        Ingresar

                    </a>

                </div>

            </div>

        </div>

    @endcan

    @can('consultar-reporte-reservas')

        <div class="col-md-6 col-lg-4">

            <div class="card tarjeta-menu shadow-sm">

                <div class="card-body">

                    <h4>Reporte de reservas</h4>

                    <p>Consultar los equipos reservados por usuario.</p>

                    <a href="{{ route('reportes.reservas') }}"
                       class="btn btn-primary">

                        Ingresar

                    </a>

                </div>

            </div>

        </div>

    @endcan

    @can('consultar-reportes')

        <div class="col-md-6 col-lg-4">

            <div class="card tarjeta-menu shadow-sm">

                <div class="card-body">

                    <h4>Reporte de mayor uso</h4>

                    <p>Consultar los equipos con mas solicitudes.</p>

                    <a href="{{ route('reportes.uso') }}"
                       class="btn btn-primary">

                        Ingresar

                    </a>

                </div>

            </div>

        </div>

    @endcan

</div>

@endsection


@extends('layouts.app')

@section('titulo', 'Inicio de sesion - SIGEL')

@section('contenido')

<div class="login-contenedor">

    <div class="login-caja shadow-sm">

        <h1>SIGEL</h1>

        <p class="text-center text-muted">

            Sistema de Gestion de Prestamos de Equipos

        </p>

        <hr>

        <h2 class="mb-4">Iniciar sesion</h2>

        @if ($errors->any())

            <div class="alert alert-danger">

                {{ $errors->first() }}

            </div>

        @endif

        <form action="{{ route('login.procesar') }}"
              method="POST">

            @csrf

            <div class="mb-3">

                <label for="correo" class="form-label">

                    Correo electronico

                </label>

                <input type="email"
                       id="correo"
                       name="correo"
                       class="form-control"
                       value="{{ old('correo') }}"
                       placeholder="Ingrese su correo"
                       required>

            </div>

            <div class="mb-3">

                <label for="password" class="form-label">

                    Contraseña

                </label>

                <div class="input-group">

                    <input type="password"
                           id="password"
                           name="password"
                           class="form-control"
                           placeholder="Ingrese su contraseña"
                           required>

                    <button type="button"
                            class="btn btn-outline-secondary"
                            onclick="mostrarPassword()">

                        Mostrar

                    </button>

                </div>

            </div>

            <div class="form-check mb-3">

                <input type="checkbox"
                       name="recordarme"
                       id="recordarme"
                       value="1"
                       class="form-check-input">

                <label for="recordarme"
                       class="form-check-label">

                    Recordarme

                </label>

            </div>

            <button type="submit"
                    class="btn btn-primary w-100">

                Iniciar sesion

            </button>

        </form>

        <p class="text-center text-muted small mt-4 mb-0">

            Universidad Tecnica Nacional - SIGEL v2

        </p>

    </div>

</div>

@endsection

@push('scripts')

<script>

    function mostrarPassword() {

        const campo = document.getElementById('password');

        if (campo.type === 'password') {

            campo.type = 'text';

        } else {

            campo.type = 'password';

        }

    }

</script>

@endpush

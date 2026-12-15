
@props(['semana', 'matriz'])

<style>

    .calendario th,
    .calendario td {
        text-align: center;
        vertical-align: middle;
        padding: 12px;
        min-width: 95px;
    }

    .calendario td.libre,
    .libre {
        background-color: #b7e4c7;
        color: #155724;
    }

    .calendario td.parcial,
    .parcial {
        background-color: #ffe69c;
        color: #664d03;
    }

    .calendario td.ocupado,
    .ocupado {
        background-color: #f5b7b1;
        color: #842029;
    }

    .calendario td.no_disponible,
    .no_disponible {
        background-color: #d6d6d6;
        color: #495057;
    }

    .calendario a {
        color: #155724;
        font-weight: bold;
    }

    .simbologia {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 4px;
        font-size: 14px;
    }

</style>

<div class="table-responsive">

    <table class="table table-bordered calendario">

        <thead class="table-dark">

            <tr>

                <th>Equipo</th>
                <th>Categoría</th>

                @foreach ($semana['dias'] as $dia)

                    <th>
                        {{ $dia->format('d/m') }}
                    </th>

                @endforeach

            </tr>

        </thead>

        <tbody>

            @forelse ($matriz as $fila)

                <tr>

                    <td>

                        <strong>
                            {{ $fila['equipo']->nombre }}
                        </strong>

                        <br>

                        <small class="text-muted">

                            {{ $fila['equipo']->codigo }}

                        </small>

                    </td>

                    <td>

                        {{ $fila['equipo']->categoria->nombre }}

                    </td>

                    @foreach ($semana['dias'] as $dia)

                        @php
                            $fechaDia = $dia->format('Y-m-d');
                            $estado = $fila['disponibilidad'][$fechaDia];
                        @endphp

                        <td class="{{ $estado }}">

                            @if ($estado === 'libre')

                                @can('gestionar-prestamos')

                                    <a href="{{ route('prestamos.create', [
                                        'equipo_id' => $fila['equipo']->id,
                                        'fecha' => $fechaDia
                                    ]) }}">

                                        Libre

                                    </a>

                                @else

                                    Libre

                                @endcan

                            @elseif ($estado === 'parcial')

                                Parcial

                            @elseif ($estado === 'ocupado')

                                Ocupado

                            @else

                                No disponible

                            @endif

                        </td>

                    @endforeach

                </tr>

            @empty

                <tr>

                    <td colspan="9" class="text-center">

                        No hay equipos para mostrar.

                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>

</div>

<hr>

<h5>Simbología</h5>

<div class="d-flex flex-wrap gap-2 mb-3">

    <span class="simbologia libre">
        Libre
    </span>

    <span class="simbologia parcial">
        Parcial
    </span>

    <span class="simbologia ocupado">
        Ocupado
    </span>

    <span class="simbologia no_disponible">
        No disponible
    </span>

</div>

@can('gestionar-prestamos')

    <p class="text-muted small mb-0">

        Presione sobre una fecha libre para registrar un préstamo.

    </p>

@endcan

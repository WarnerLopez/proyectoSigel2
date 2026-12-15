@props(['semana', 'matriz'])

<style>
    .calendario {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .calendario th,
    .calendario td {
        border: 1px solid #ccc;
        padding: 12px;
        text-align: center;
    }

    .calendario th {
        background-color: #f2f2f2;
    }

    .libre {
        background-color: #b7e4c7;
    }

    .parcial {
        background-color: #ffe69c;
    }

    .ocupado {
        background-color: #f5b7b1;
    }

    .no_disponible {
        background-color: #d6d6d6;
    }
</style>

<table class="calendario">

    <thead>
        <tr>
            <th>Equipo</th>
            <th>Categoría</th>

            @foreach ($semana['dias'] as $dia)
                <th>{{ $dia->format('d/m') }}</th>
            @endforeach
        </tr>
    </thead>

    <tbody>

        @forelse ($matriz as $fila)

            <tr>
                <td>
                    {{ $fila['equipo']->nombre }}
                    <br>
                    {{ $fila['equipo']->codigo }}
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
                <td colspan="9">
                    No hay equipos para mostrar.
                </td>
            </tr>

        @endforelse

    </tbody>

</table>

<h3>Simbología</h3>

<p>
    <span class="libre">Libre</span> |
    <span class="parcial">Parcial</span> |
    <span class="ocupado">Ocupado</span> |
    <span class="no_disponible">No disponible</span>
</p>
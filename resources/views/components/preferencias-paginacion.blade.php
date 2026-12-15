
<form method="GET"
      action="{{ url()->current() }}"
      class="d-flex flex-wrap align-items-center gap-2 mb-3">

    @foreach (request()->except(['page', 'por_pagina']) as $nombre => $valor)

        @if (is_scalar($valor))

            <input type="hidden"
                   name="{{ $nombre }}"
                   value="{{ $valor }}">

        @endif

    @endforeach

    <label for="por_pagina" class="form-label mb-0">

        Registros por página:

    </label>

    <select name="por_pagina"
            id="por_pagina"
            class="form-select form-select-sm w-auto">

        @foreach ([5, 10, 15, 20, 25] as $cantidad)

            <option value="{{ $cantidad }}"
                @selected(request()->attributes->get('por_pagina', 10) == $cantidad)>

                {{ $cantidad }}

            </option>

        @endforeach

    </select>

    <button type="submit" class="btn btn-primary btn-sm">

        Aplicar

    </button>

</form>

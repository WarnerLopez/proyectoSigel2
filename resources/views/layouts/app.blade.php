<!DOCTYPE html>
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>@yield('titulo', 'SIGEL')</title>

    <link rel="stylesheet"
          href="{{ asset('css/bootstrap.min.css') }}">

    <link rel="stylesheet"
          href="{{ asset('css/style.css') }}">

</head>
<body>

    @auth

        <nav class="navbar navbar-dark">

            <div class="container">

                <a class="navbar-brand"
                   href="{{ route('dashboard') }}">
                    SIGEL
                </a>

                <div class="d-flex align-items-center flex-wrap gap-3">

                    <span class="text-white">

                        {{ auth()->user()->nombre }}

                    </span>

                    <a href="{{ route('dashboard') }}"
                       class="btn btn-outline-light btn-sm">

                        Inicio

                    </a>

                    <form action="{{ route('logout') }}"
                          method="POST">

                        @csrf

                        <button type="submit"
                                class="btn btn-danger btn-sm">

                            Cerrar sesion

                        </button>

                    </form>

                </div>

            </div>

        </nav>

        <main class="container contenido">

            @yield('contenido')

        </main>

        <footer class="pie-pagina">

            SIGEL v2 - Programacion en Ambiente Web I

        </footer>

    @else

        @yield('contenido')

    @endauth

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}">
    </script>

    @stack('scripts')

</body>
</html>

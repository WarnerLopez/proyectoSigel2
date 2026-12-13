<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear usuario - SIGEL</title>
</head>
<body>

    <h1>Crear usuario</h1>

    <a href="{{ route('usuarios.index') }}">Volver</a>

    @foreach($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach

    <form method="POST" action="{{ route('usuarios.store') }}">

        @csrf

        <p>
            <label>Nombre:</label>
            <input type="text" name="nombre"
                   value="{{ old('nombre') }}" required>
        </p>

        <p>
            <label>Correo:</label>
            <input type="email" name="correo"
                   value="{{ old('correo') }}" required>
        </p>

        <p>
            <label>Contraseña:</label>
            <input type="password" name="password" required>
        </p>

        <p>
            <label>Confirmar contraseña:</label>
            <input type="password"
                   name="password_confirmation" required>
        </p>

        <p>
            <label>Rol:</label>

            <select name="rol_id" required>
                <option value="">Seleccione un rol</option>

                @foreach($roles as $rol)
                    <option value="{{ $rol->id }}"
                        @selected(old('rol_id') == $rol->id)>
                        {{ $rol->nombre }}
                    </option>
                @endforeach
            </select>
        </p>

        <p>
            <label>Categoria:</label>

            <select name="categoria_id">
                <option value="">Sin categoria</option>

                @foreach($categorias as $categoria)
                    <option value="{{ $categoria->id }}"
                        @selected(old('categoria_id') == $categoria->id)>
                        {{ $categoria->nombre }}
                    </option>
                @endforeach
            </select>
        </p>

        <p>La categoria es obligatoria para los operadores.</p>

        <p>
            <label>Estado:</label>

            <select name="activo">
                <option value="1" @selected(old('activo', 1) == 1)>
                    Activo
                </option>

                <option value="0" @selected(old('activo', 1) == 0)>
                    Inactivo
                </option>
            </select>
        </p>

        <button type="submit">Guardar usuario</button>

    </form>

</body>
</html>
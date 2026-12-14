<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar usuario - SIGEL</title>
</head>
<body>

    <h1>Editar usuario</h1>

    <a href="{{ route('usuarios.index') }}">Volver</a>

    @foreach($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach

    <form method="POST"
          action="{{ route('usuarios.update', $usuario) }}">

        @csrf
        @method('PUT')

        <p>
            <label>Nombre:</label>
            <input type="text" name="nombre"
                   value="{{ old('nombre', $usuario->nombre) }}" required>
        </p>

        <p>
            <label>Correo:</label>
            <input type="email" name="correo"
                   value="{{ old('correo', $usuario->correo) }}" required>
        </p>

        <p>
            <label>Nueva contraseña:</label>
            <input type="password" name="password">
        </p>

        <p>
            <label>Confirmar contraseña:</label>
            <input type="password" name="password_confirmation">
        </p>

        <p>Deje la contraseña vacia si no desea cambiarla.</p>

        <p>
            <label>Rol:</label>

            <select name="rol_id" required>
                @foreach($roles as $rol)
                    <option value="{{ $rol->id }}"
                        @selected(old('rol_id', $usuario->rol_id) == $rol->id)>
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
                        @selected(old('categoria_id', $usuario->categoria_id) == $categoria->id)>
                        {{ $categoria->nombre }}
                    </option>
                @endforeach
            </select>
        </p>

        <p>
            <label>Estado:</label>

            <select name="activo">
                <option value="1"
                    @selected(old('activo', $usuario->activo) == 1)>
                    Activo
                </option>

                <option value="0"
                    @selected(old('activo', $usuario->activo) == 0)>
                    Inactivo
                </option>
            </select>
        </p>

        <button type="submit">Actualizar usuario</button>

    </form>

</body>
</html>
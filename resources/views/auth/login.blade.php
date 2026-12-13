<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio de sesión - SIGEL</title>
</head>
<body>

    <h1>SIGEL</h1>
    <h2>Inicio de sesión</h2>

    @if ($errors->any())
        <p>{{ $errors->first() }}</p>
    @endif

    <form action="{{ route('login.procesar') }}" method="POST">
        @csrf

        <label for="correo">Correo electrónico</label>
        <input type="email" id="correo" name="correo"
               value="{{ old('correo') }}" required>

        <label for="password">Contraseña</label>
        <input type="password" id="password"
               name="password" required>

        <button type="submit">Iniciar sesión</button>
    </form>

</body>
</html>
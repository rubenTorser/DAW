<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Credenciales del usuario</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <main class="caja">
        <h1 class="titulo">Credenciales del usuario</h1>
        <form action="bienvenida.php" method="POST">
            <label for="usuario">Usuario</label>
            <input type="text" id="usuario" name="usuario" required>
            <label for="contrasena">Contraseña</label>
            <input type="password" id="contrasena" name="contrasena" required>
            <input type="submit" name="login" value="LOGIN">
        </form>
    </main>
</body>
</html>

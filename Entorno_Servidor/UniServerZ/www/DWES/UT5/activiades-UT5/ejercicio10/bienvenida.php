<?php
session_start();

const USUARIO_VALIDO = 'admin';
// Hash de la contraseña válida generado con password_hash(): la contraseña nunca se guarda en claro.
const HASH_CONTRASENA = '$2y$10$TwWvp7Lri4gxSMHEDne8Se8vvSKMm3vIcOPu3ivnDrcRGsD4ACBBC';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: inicio.php');
    exit;
}

$usuario = $_POST['usuario'] ?? '';
$contrasena = $_POST['contrasena'] ?? '';

$accesoPermitido = $usuario === USUARIO_VALIDO
    && is_string($contrasena)
    && password_verify($contrasena, HASH_CONTRASENA);

// Cada intento de login empieza una ejecución nueva: descartamos los datos de la anterior.
$_SESSION = [];

if ($accesoPermitido) {
    // Nuevo identificador de sesión tras el login para evitar la fijación de sesión.
    session_regenerate_id(true);

    // $_POST se pierde al pasar a la siguiente página, así que lo guardamos en la sesión.
    // La contraseña se guarda oculta: así se ve que llegó por $_POST sin almacenarla en claro.
    $_SESSION['datosPost'] = $_POST;
    $_SESSION['datosPost']['contrasena'] = '*****';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenida</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <main class="caja">
        <?php if ($accesoPermitido): ?>
            <h1 class="titulo">¡¡Bienvenido!!</h1>
            <form action="tratamiento.php" method="POST">
                <input type="submit" name="seguir" value="SEGUIR">
            </form>
        <?php else: ?>
            <h1 class="titulo">Acceso denegado</h1>
            <p>Usuario o contraseña incorrectos.</p>
            <p><a href="inicio.php">Volver a intentarlo</a></p>
        <?php endif; ?>
    </main>
</body>
</html>

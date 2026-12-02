<?php
session_start();
require_once __DIR__ . '/datosTratamiento.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['datosPost'])) {
    header('Location: inicio.php');
    exit;
}

$errores = [];

if (!in_array($_POST['rol'] ?? '', ROLES, true)) {
    $errores[] = 'Selecciona un rol válido.';
}

if (!in_array($_POST['acceso'] ?? '', ACCESOS, true)) {
    $errores[] = 'Selecciona un acceso válido.';
}

// Los checkbox sin marcar no se envían, así que los permisos pueden no llegar.
$permisosElegidos = $_POST['permisos'] ?? [];
if (!is_array($permisosElegidos)) {
    $errores[] = 'Los permisos no son válidos.';
} else {
    foreach ($permisosElegidos as $permiso) {
        if (!in_array($permiso, PERMISOS, true)) {
            $errores[] = 'Los permisos no son válidos.';
            break;
        }
    }
}

if ($errores === []) {
    // Sin la sesión, $_POST solo tendría los datos de este último formulario (como en la UT4).
    $postUltimaPeticion = $_POST;

    // Recuperamos la información completa: lo guardado en la sesión más lo que acaba de llegar.
    $_POST = array_merge($_SESSION['datosPost'], $_POST);

    // La ejecución ha terminado: cerramos la sesión para que la próxima empiece de cero.
    $_SESSION = [];
    session_destroy();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contenido de $_POST</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <main class="caja">
        <?php if ($errores !== []): ?>
            <h1 class="titulo">Datos no válidos</h1>
            <ul>
                <?php foreach ($errores as $error): ?>
                    <li><?= $error ?></li>
                <?php endforeach; ?>
            </ul>
            <p><a href="tratamiento.php">Volver al formulario</a></p>
        <?php else: ?>
            <h1 class="titulo">Contenido de $_POST al finalizar</h1>

            <h2>Lo que llega solo en la última petición</h2>
            <pre><?= htmlspecialchars(print_r($postUltimaPeticion, true)) ?></pre>

            <h2>Información completa recuperada de la sesión</h2>
            <pre><?= htmlspecialchars(print_r($_POST, true)) ?></pre>

            <p><a href="inicio.php">Volver a empezar</a></p>
        <?php endif; ?>
    </main>
</body>
</html>

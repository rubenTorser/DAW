<?php
session_start();
require_once __DIR__ . '/datosTratamiento.php';

// Sin un login correcto no se puede llegar a esta página.
if (!isset($_SESSION['datosPost'])) {
    header('Location: inicio.php');
    exit;
}

// Añadimos a la sesión el $_POST que llega desde la bienvenida (el botón SEGUIR).
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['datosPost'] = array_merge($_SESSION['datosPost'], $_POST);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tratamiento del usuario</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <main class="caja">
        <h1 class="titulo">TRATAMIENTO DEL USUARIO</h1>
        <form action="resultado.php" method="POST">
            <fieldset>
                <legend>Rol y permisos</legend>

                <p>
                    Rol:
                    <?php foreach (ROLES as $rol): ?>
                        <label><input type="radio" name="rol" value="<?= $rol ?>" required> <?= $rol ?></label>
                    <?php endforeach; ?>
                </p>

                <p>
                    <label for="acceso">Acceso:</label>
                    <select id="acceso" name="acceso" required>
                        <option value="">Seleccione un acceso</option>
                        <?php foreach (ACCESOS as $acceso): ?>
                            <option value="<?= $acceso ?>"><?= $acceso ?></option>
                        <?php endforeach; ?>
                    </select>
                </p>

                <p>
                    Permisos:
                    <?php foreach (PERMISOS as $permiso): ?>
                        <label><input type="checkbox" name="permisos[]" value="<?= $permiso ?>"> <?= $permiso ?></label>
                    <?php endforeach; ?>
                </p>
            </fieldset>

            <input type="reset" value="Eliminar Datos">
            <input type="submit" name="enviar" value="Seguir">
        </form>
    </main>
</body>
</html>

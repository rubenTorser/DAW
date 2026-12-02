<?php
// No nos fiamos del valor de la cookie: si no es un número entero válido, contamos desde cero.
$visitasAnteriores = filter_var($_COOKIE['visitas'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
$visitas = $visitasAnteriores === false ? 1 : $visitasAnteriores + 1;

// La cookie dura 30 días para que el contador se conserve aunque se cierre el navegador.
// $_COOKIE no cambia hasta la siguiente petición, por eso mostramos $visitas y no $_COOKIE['visitas'].
setcookie('visitas', $visitas, time() + 30 * 24 * 3600);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Control de visitas</title>
    <style>
        .caja {
            box-sizing: border-box;
            width: 620px;
            max-width: 100%;
            border: 6px double gray;
            padding: 5px;
            text-align: center;
        }

        .titulo {
            font-size: 36px;
            margin: 0 0 30px;
        }
    </style>
</head>
<body>
    <main class="caja">
        <h1 class="titulo">Control de visitas</h1>
        <?php if ($visitas === 1): ?>
            <p>¡¡Bienvenido!! Es la primera vez que visitas esta página.</p>
        <?php else: ?>
            <p>Has visitado esta página <?= $visitas ?> veces.</p>
        <?php endif; ?>
        <p><a href="inicio.php">Volver a visitar la página</a></p>
    </main>
</body>
</html>

<?php

$bd_host = "localhost";
$bd_usuario = "root";
$bd_contrasena = "root";
$bd_nombre = "ciclos";
$bd_puerto = "3307";

$conexion = mysqli_connect($bd_host, $bd_usuario, $bd_contrasena, $bd_nombre, $bd_puerto);

if(mysqli_connect_errno()){
    echo "Fallo al conectar a MySQL: " . mysqli_connect_error();
    exit();
}
else{
    echo "Conexión establecida con éxito a la base de datos '$bd_nombre'";

    if(mysqli_select_db($conexion, $bd_nombre)){
        echo "<br>Base de datos '$bd_nombre' seleccionada correctamente.";

        $query = "SELECT nombre, id_curso FROM alumno WHERE edad > 18";

        $resultado = mysqli_query($conexion, $query);

        echo "<br><br>";

        var_dump($resultado);

        echo "<br><br>";

        if($resultado){
            echo "<br>Consulta ejecutada con éxito.";

            while($fila = mysqli_fetch_assoc($resultado)){
                echo "<br>Nombre: " . $fila['nombre'] . ", ID del curso: " . $fila['id_curso'];
            }
        }
        else{
            echo "<br>Error al ejecutar la consulta: " . mysqli_error($conexion);
        }
    }
    else{
        echo "<br>Error al seleccionar la base de datos '$bd_nombre': " . mysqli_error($conexion);
    }
}

?>
<?php

$bd_host = "localhost";
$bd_usuario = "root";
$bd_contrasena = "root";
$bd_nombre = "ciclos";
$bd_puerto = "3307";

try{

    $conexion = mysqli_connect($bd_host, $bd_usuario, $bd_contrasena, $bd_nombre, $bd_puerto);


    if(!mysqli_connect_errno()){
        echo "Conexión establecida con éxito a la base de datos '$bd_nombre'";

        if(mysqli_select_db($conexion, $bd_nombre)){
            echo "<br>Base de datos '$bd_nombre' seleccionada correctamente.";

            $query = "SELECT nombre, id_curso FROM alumno WHERE edad > 18";

            $resultado1 = mysqli_query($conexion, $query);


            if(mysqli_affected_rows($conexion) > 0)
                {
                    echo "<br>Resultados de la consulta con fetch_object:<br>";
                    $fila=mysqli_fetch_object($resultado1);
                    while($fila){
                        echo $fila->nombre." - ".$fila->id_curso."<br>";
                        $fila=mysqli_fetch_object($resultado1);
                    }
                }
            else{
                echo "<br>No se encontraron filas que cumplan con la condición.";
            }

            mysqli_free_result($resultado1);


            echo "<br><br>";


            $resultado2 = mysqli_query($conexion, $query);

            if($resultado2){
                echo "<br>Consulta ejecutada con fetch_assoc.";

                while($fila = mysqli_fetch_assoc($resultado2)){
                    echo "<br>Nombre: " . $fila['nombre'] . ", ID del curso: " . $fila['id_curso'];
                }
            }
            else{
                echo "<br>Error al ejecutar la consulta: " . mysqli_error($conexion);
            }

            mysqli_free_result($resultado2);


            echo "<br><br>";


            $resultado3 = mysqli_query($conexion, $query);

            if($resultado3){
                echo "<br>Consulta ejecutada con fetch_array.";

                while($fila = mysqli_fetch_array($resultado3)){
                    echo "<br>Nombre: " . $fila[0] . ", ID del curso: " . $fila[1];
                }
            }
            else{
                echo "<br>Error al ejecutar la consulta: " . mysqli_error($conexion);
            }
            mysqli_free_result($resultado3);
        }
    }

} catch(mysqli_sql_exception $e){
    echo "<br>Error al conectar a la base de datos: " . $e->getMessage();
}

?>
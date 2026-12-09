<?php

$bd_host = "localhost";
$bd_usuario = "root";
$bd_contrasena = "root";
$bd_nombre = "ciclos";
$bd_puerto = "3307";

try{

    $conexion = new mysqli($bd_host, $bd_usuario, $bd_contrasena, $bd_nombre, $bd_puerto);


    if(!$conexion->connect_errno){
        echo "Conexión establecida con éxito a la base de datos '$bd_nombre'";

        if($conexion->select_db($bd_nombre)){
            echo "<br>Base de datos '$bd_nombre' seleccionada correctamente.";

            $query = "SELECT nombre, id_curso FROM alumno WHERE edad > 18";

            $resultado1 = $conexion->query($query);



            if($conexion->affected_rows > 0)
                {
                    echo "<br>Resultados de la consulta con fetch_object:<br>";
                    $fila=$resultado1->fetch_object();
                    while($fila){
                        echo $fila->nombre." - ".$fila->id_curso."<br>";
                        $fila=$resultado1->fetch_object();
                    }
                }
            else{
                echo "<br>No se encontraron filas que cumplan con la condición.";
            }

            // Liberar el resultado
            $resultado1->free();


            echo "<br><br>";


            $resultado2 = $conexion->query($query);

            if($resultado2){
                echo "<br>Consulta ejecutada con fetch_assoc.";

                while($fila = $resultado2->fetch_assoc()){
                    echo "<br>Nombre: " . $fila['nombre'] . ", ID del curso: " . $fila['id_curso'];
                }
            }
            else{
                echo "<br>Error al ejecutar la consulta: " . $conexion->error;
            }

            $resultado2->free();

            echo "<br><br>";


            $resultado3 = $conexion->query($query);

            if($resultado3){
                echo "<br>Consulta ejecutada con fetch_array.";

                while($fila = $resultado3->fetch_array()){
                    echo "<br>Nombre: " . $fila[0] . ", ID del curso: " . $fila[1];
                }
            }
            else{
                echo "<br>Error al ejecutar la consulta: " . $conexion->error;
            }
            $resultado3->free();
        }
    }

    $conexion->close();

} catch(mysqli_sql_exception $e){
    echo "<br>Error al conectar a la base de datos: " . $e->getMessage();
}

?>
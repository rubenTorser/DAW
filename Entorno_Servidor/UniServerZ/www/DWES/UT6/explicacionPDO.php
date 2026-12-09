<?php

$bd_host = "localhost";
$bd_usuario = "root";
$bd_contrasena = "root";
$bd_nombre = "ciclos";
$bd_puerto = "3307";

try{

    $conexion = new PDO("mysql:host=$bd_host; port=$bd_puerto; dbname=$bd_nombre", $bd_usuario, $bd_contrasena);


    if(!$conexion->errorCode()){
        echo "Conexión establecida con éxito a la base de datos '$bd_nombre'";

        $query = "SELECT nombre, id_curso FROM alumno WHERE edad > 18";

        $resultado1 = $conexion->query($query);

        if($resultado1->rowCount() > 0){
            echo "<br>Resultados de la consulta con fetch_object:<br>";
            $fila=$resultado1->fetch(PDO::FETCH_OBJ);
            while($fila){
                echo $fila->nombre." - ".$fila->id_curso."<br>";
                $fila=$resultado1->fetch(PDO::FETCH_OBJ);
            }
        }
        else{
            echo "<br>No se encontraron filas que cumplan con la condición.";
        }

        // Liberar el resultado
        $resultado1->closeCursor();


        echo "<br><br>";


        $resultado2 = $conexion->query($query);

        if($resultado2){
            echo "<br>Consulta ejecutada con fetch_assoc.";

            while($fila = $resultado2->fetch(PDO::FETCH_ASSOC)){
                echo "<br>Nombre: " . $fila['nombre'] . ", ID del curso: " . $fila['id_curso'];
            }
        }
        else{
            echo "<br>Error al ejecutar la consulta: " . $conexion->errorInfo()[2];
        }

        $resultado2->closeCursor();

        echo "<br><br>";


        $resultado3 = $conexion->query($query);
        
        if($resultado3){
            echo "<br>Consulta ejecutada con fetch_array.";

            while($fila = $resultado3->fetch(PDO::FETCH_NUM)){
                echo "<br>Nombre: " . $fila[0] . ", ID del curso: " . $fila[1];
            }
        }
        else{
            echo "<br>Error al ejecutar la consulta: " . $conexion->errorInfo()[2];
        }
        $resultado3->closeCursor();
    }
    

    $conexion=NULL;

} catch(PDOException $e){
    echo "<br>Error al conectar a la base de datos: " . $e->getMessage();
}

?>
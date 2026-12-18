<?php

$conexion = new PDO('mysql:host=localhost:3307;dbname=ciclos', 'root', 'root');

$conexion->beginTransaction(); //Desactiva el autocommit y comienza la transacción

$query = 'DELETE FROM alumno WHERE id_al=3';

$resultado = $conexion->query($query);

if($resultado->rowCount() > 0){
    echo 'El alumno ha sido borrado. <br>';
}
else{
    echo 'No se ha encontrado el alumno. <br>';
}

$conexion->rollBack(); //Deshace la transacción

$conexion->commit(); //Confirma la transacción
?>

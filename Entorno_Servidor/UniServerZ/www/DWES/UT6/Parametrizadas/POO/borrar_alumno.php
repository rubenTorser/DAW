<?php

$conexion = new mysqli("localhost:3307", "root", "root", "ciclos");

$consulta = "DELETE FROM alumno WHERE id_al = ?";

$preparada = $conexion->prepare($consulta);

$id=htmlspecialchars($_POST['id_al']);

$preparada->bind_param("i", $id);

$preparada->execute();

if($preparada->affected_rows > 0){
    echo "Alumno borrado correctamente.";
}
else{
    echo "Error al borrar el alumno: " . $conexion->error;
}

$conexion->close();

?>
<?php

$conexion = new PDO("mysql:host=localhost:3307;dbname=ciclos", "root", "root");

$consulta = "UPDATE alumno SET nombre = :param1 WHERE nombre = :param2";

$preparada = $conexion->prepare($consulta);

$nombreActual=htmlspecialchars($_POST['nom_ac']);

$nombreNuevo=htmlspecialchars($_POST['nom_nu']);

$preparada->execute(array(':param1' => $nombreNuevo, ':param2' => $nombreActual));

if($preparada->rowCount() > 0){
    echo "Alumno modificado correctamente.";
}
else{
    echo "Error al modificar el alumno";
}

$conexion=null;
?>
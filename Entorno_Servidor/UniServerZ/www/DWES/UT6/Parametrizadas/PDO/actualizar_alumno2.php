<?php

$conexion = new PDO("mysql:host=localhost:3307;dbname=ciclos", "root", "root");

$consulta = "UPDATE alumno SET nombre = ? WHERE nombre = ?";

$preparada = $conexion->prepare($consulta);

$nombreActual=htmlspecialchars($_POST['nom_ac']);

$nombreNuevo=htmlspecialchars($_POST['nom_nu']);

$preparada->execute(array($nombreNuevo, $nombreActual));

if($preparada->rowCount() > 0){
    echo "Alumno modificado correctamente.";
}
else{
    echo "Error al modificar el alumno";
}

$conexion=null;
?>
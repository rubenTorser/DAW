<?php

$conexion = mysqli_connect("localhost:3307", "root", "root", "ciclos");

$consulta = "UPDATE alumno SET nombre = ? WHERE nombre = ?";

$preparada = mysqli_prepare($conexion, $consulta);

$nombreActual=htmlspecialchars($_POST['nom_ac']);

$nombreNuevo=htmlspecialchars($_POST['nom_nu']);

mysqli_stmt_bind_param($preparada, "ss", $nombreNuevo, $nombreActual);

mysqli_execute($preparada);

if(mysqli_affected_rows($conexion) > 0){
    echo "Alumno modificado correctamente.";
}
else{
    echo "Error al modificar el alumno: " . mysqli_error($conexion);
}

mysqli_close($conexion);
?>
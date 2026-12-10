<?php

$conexion = mysqli_connect("localhost:3307", "root", "root", "ciclos");

$consulta = "DELETE FROM alumno WHERE id_al = ?";

$preparada = mysqli_prepare($conexion, $consulta);

$id=htmlspecialchars($_POST['id_al']);

mysqli_stmt_bind_param($preparada, "i", $id);

mysqli_execute($preparada);

if(mysqli_affected_rows($conexion) > 0){
    echo "Alumno borrado correctamente.";
}
else{
    echo "Error al borrar el alumno: " . mysqli_error($conexion);
}

mysqli_close($conexion);
?>
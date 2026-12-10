<?php

$conexion = mysqli_connect("localhost:3307", "root", "root", "ciclos");

$consulta = "INSERT INTO alumno (id_al, nombre, edad, id_curso) VALUES (?, ?, ?, ?)";

$preparada = mysqli_prepare($conexion, $consulta);

$id=htmlspecialchars($_POST['id_al']);
$nombre=htmlspecialchars($_POST['nom']);
$edad=htmlspecialchars($_POST['edad']);
$curso=htmlspecialchars($_POST['codigo']);

mysqli_stmt_bind_param($preparada, "isii", $id, $nombre, $edad, $curso);

mysqli_execute($preparada);

if(mysqli_affected_rows($conexion) > 0){
    echo "Alumno insertado correctamente.";
}
else{
    echo "Error al insertar el alumno: " . mysqli_error($conexion);
}

mysqli_close($conexion);
?>
<?php
require_once('../modelo/conexion.php');
require_once('../modelo/alumno.php');
session_start();
$db_host="localhost";$db_usuario="root";$db_clave="root";$db_nombre="ciclos";
$conexion=new Conexion($db_host,$db_usuario,$db_clave,$db_nombre);
$alumno= new Alumno();
$edad=(int)htmlspecialchars($_POST['edad']);
$id_curso=(int)htmlspecialchars($_POST['codigo']);
$_SESSION['salida']=$alumno->consultarDatos($conexion->conexion,$edad,$id_curso);
header ('location:../vista/resultados.php');
mysqli_close($conexion);
?> 
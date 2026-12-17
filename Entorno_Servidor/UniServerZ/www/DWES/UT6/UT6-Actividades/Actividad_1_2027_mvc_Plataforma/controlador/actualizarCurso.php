<?php
require_once('../modelo/conexion.php');
require_once('../modelo/curso.php');
session_start();
$db_host="localhost";$db_usuario="root";$db_clave="root";$db_nombre="ciclos";
$conexion=new Conexion($db_host,$db_usuario,$db_clave,$db_nombre);
$curso= new Curso();
$nombre_actual=htmlspecialchars($_POST['nom_ac']);
$nombre_nuevo=htmlspecialchars($_POST['nom_nu']);
$_SESSION['salida']=$curso->Actualizar($conexion->conexion,$nombre_nuevo,$nombre_actual);
header ('location:../vista/resultados.php');
$conexion=null; 
?>
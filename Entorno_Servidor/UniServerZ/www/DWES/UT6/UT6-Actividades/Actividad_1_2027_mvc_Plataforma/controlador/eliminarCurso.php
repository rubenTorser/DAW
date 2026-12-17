<?php
require_once('../modelo/conexion.php');
require_once('../modelo/curso.php');
session_start();
$db_host="localhost";$db_usuario="root";$db_clave="root";$db_nombre="ciclos";
$conexion=new Conexion($db_host,$db_usuario,$db_clave,$db_nombre);
$curso= new Curso();
$id_cu=(int)htmlspecialchars($_POST['id_cu']);
$_SESSION['salida']=$curso->Eliminar($conexion->conexion,$id_cu);
header ('location:../vista/resultados.php');
$conexion=null;
?> 
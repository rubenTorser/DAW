<?php
require_once('../modelo/conexion.php');
require_once('../modelo/curso.php');
session_start();
$db_host="localhost";$db_usuario="root";$db_clave="root";$db_nombre="ciclos";
$conexion=new Conexion($db_host,$db_usuario,$db_clave,$db_nombre);
$curso= new Curso();
$_SESSION['salida']=$curso->consultarDatos($conexion->conexion);
header ('location:../vista/resultados.php');
$conexion=null;
?> 
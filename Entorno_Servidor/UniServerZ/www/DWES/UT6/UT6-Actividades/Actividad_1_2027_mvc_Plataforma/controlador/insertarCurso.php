<?php
require_once('../modelo/conexion.php');
require_once('../modelo/curso.php');
session_start();
$db_host="localhost";$db_usuario="root";$db_clave="root";$db_nombre="ciclos";
$conexion=new Conexion($db_host,$db_usuario,$db_clave,$db_nombre);
$curso= new Curso();
$id_curso=(int)htmlspecialchars($_POST['id_cu']);
$nombre=htmlspecialchars($_POST['nom_cu']);
echo $id_curso ." ".$nombre;
$_SESSION['salida']=$curso->Insertar($conexion->conexion,$id_curso,$nombre);
header ('location:../vista/resultados.php');
$conexion=null;
?>
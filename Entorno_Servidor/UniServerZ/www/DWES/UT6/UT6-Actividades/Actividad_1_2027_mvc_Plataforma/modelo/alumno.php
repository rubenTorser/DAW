<?php
class Alumno
{
public function __construct()
{}

public function consultarDatos ($conexion,$edad,$curso):string 
{
	$salida="";
	$consulta='Select id_al FROM alumno
	          WHERE  edad=? and id_curso=?';
	$preparada=mysqli_prepare($conexion,$consulta);
	mysqli_stmt_bind_param($preparada,'ii',$edad,$curso);
	mysqli_stmt_execute($preparada);
	mysqli_stmt_bind_result($preparada,$id_al);
	while (mysqli_stmt_fetch($preparada))
		{
			$salida.=$id_al." ";			
		}
	echo $salida;	
mysqli_stmt_close($preparada);
return ($salida);
}

public function Eliminar ($conexion, 
                          $codigo):string 
{
	$salida="";
	$consulta='DELETE FROM alumno WHERE id_al=?';
	$preparada=mysqli_prepare($conexion,$consulta);
	mysqli_stmt_bind_param($preparada,'i',$codigo);
	mysqli_stmt_execute($preparada);
	if ((mysqli_stmt_num_rows($preparada))==0)
		{
			$salida= "Eliminación realizada";		
		}
		
mysqli_stmt_close($preparada);
return ($salida);
}

public function Actualizar ($conexion,$nom_nuevo,$nom_viejo):string 
{
	$salida="";
	$consulta='UPDATE alumno SET nombre=? WHERE nombre=?';
	$preparada=mysqli_prepare($conexion,$consulta);
	mysqli_stmt_bind_param($preparada,'ss',$nom_nuevo,$nom_viejo);
	mysqli_stmt_execute($preparada);
	if ((mysqli_stmt_num_rows($preparada))==0)
		{
			$salida= "Actualización realizada";		
		}
		
mysqli_stmt_close($preparada);
return ($salida); 
}

public function Insertar ($conexion,$id_al,$nombre,$edad,$id_curso):string 
{
$salida="";
	$consulta='INSERT INTO alumno VALUES (?,?,?,?)';
	$preparada=mysqli_prepare($conexion,$consulta);
	mysqli_stmt_bind_param($preparada,'isii',$id_al,$nombre,$edad,$id_curso);
	mysqli_stmt_execute($preparada);
	if ((mysqli_stmt_num_rows($preparada))==0)
		{
			$salida= "Inserción realizada";		
		}
	mysqli_stmt_close($preparada);
return ($salida);
}
}//cierre de la clase

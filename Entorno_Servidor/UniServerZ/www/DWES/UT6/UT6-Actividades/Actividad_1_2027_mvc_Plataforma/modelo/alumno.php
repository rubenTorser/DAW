<?php
class Alumno
{
public function __construct()
{}

public function consultarDatos ($conexion,$edad,$curso):string 
{
	$salida="";
	$consulta='SELECT id_al FROM alumno WHERE  edad=? AND id_curso=?';
	$preparada=$conexion->prepare($consulta);
	$preparada->execute(array($edad,$curso));
	$resultado=$preparada->fetchAll(PDO::FETCH_ASSOC);
	if(!empty($resultado)){
		foreach ($resultado as $fila) {
			$salida .= $fila['id_al'] . " ";
		}
	}
	else{
		$salida='No hay ningún alumno con esos datos';
	}
	$preparada->closeCursor();
	return ($salida);
}

public function Eliminar ($conexion, $codigo):string 
{
	$salida="";
	$consulta='DELETE FROM alumno WHERE id_al=?';
	$preparada=$conexion->prepare($consulta);
	$preparada->execute(array($codigo));
	if ($preparada->rowCount() > 0)
		{
			$salida= "Eliminación realizada";		
		}
		
	$preparada->closeCursor();
	return ($salida);
}

public function Actualizar ($conexion,$nom_nuevo,$nom_viejo):string 
{
	$salida="";
	$consulta='UPDATE alumno SET nombre=? WHERE nombre=?';
	$preparada=$conexion->prepare($consulta);
	$preparada->execute(array($nom_nuevo,$nom_viejo));
	if ($preparada->rowCount() > 0)
		{
			$salida= "Actualización realizada";		
		}
		else{

		}
		
	$preparada=null;
	return ($salida); 
}

public function Insertar ($conexion,$id_al,$nombre,$edad,$id_curso):string 
{
	$salida="";
	$consulta='INSERT INTO alumno VALUES (?,?,?,?)';
	$preparada=$conexion->prepare($consulta);
	$preparada->execute(array($id_al,$nombre,$edad,$id_curso));
	if ($preparada->rowCount() > 0)
		{
			$salida= "Inserción realizada";		
		}
	$preparada=null;
	return ($salida);
}
}//cierre de la clase

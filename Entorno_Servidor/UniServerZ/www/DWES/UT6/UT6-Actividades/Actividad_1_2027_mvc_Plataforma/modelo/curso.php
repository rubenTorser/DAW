<?php
class Curso
{
public function __construct()
{}

public function consultarDatos($conexion):string 
{
	$salida="";
	$consulta='SELECT * FROM curso';
	$preparada=$conexion->prepare($consulta);
	$preparada->execute();
	$resultado=$preparada->fetchAll(PDO::FETCH_ASSOC);
	if(!empty($resultado)){
        $salida = "<table border='1'><tr><th>ID Curso</th><th>Denominación</th></tr>";
		foreach ($resultado as $fila) {
			$salida .= "<tr><td>" . $fila['id_curso'] . "</td><td>" . $fila['deno'] . "</td></tr>";
		}
		$salida .= "</table>";
	}
	else{
		$salida='No hay ningún curso con esos datos';
	}
	$preparada->closeCursor();
	return ($salida);
}

public function Eliminar ($conexion, $codigo):string 
{
	$salida="";
	$consulta='DELETE FROM curso WHERE id_curso=?';
	$preparada=$conexion->prepare($consulta);
	$preparada->execute(array($codigo));
	if ($preparada->rowCount() > 0){
		$salida= "Eliminación realizada";		
	}
	else{
		$salida= "No se ha podido eliminar el curso";
	}
		
	$preparada->closeCursor();
	return ($salida);
}

public function Actualizar ($conexion,$nom_nuevo,$nom_viejo):string 
{
	$salida="";
	$consulta='UPDATE curso SET deno=? WHERE deno=?';
	$preparada=$conexion->prepare($consulta);
	$preparada->execute(array($nom_nuevo,$nom_viejo));
	if ($preparada->rowCount() > 0)
		{
			$salida= "Actualización realizada";		
		}
		else{
			$salida= "No se ha podido actualizar el curso";
		}
		
	$preparada=null;
	return ($salida); 
}

public function Insertar ($conexion,$id_curso,$nombre):string 
{
    try{
        $salida="";
        $consulta='INSERT INTO curso (id_curso, deno) VALUES (?,?)';
        $preparada=$conexion->prepare($consulta);
        $preparada->execute(array($id_curso,$nombre));
        if ($preparada->rowCount() > 0){
            $salida= "Inserción realizada";		
        }
        $preparada=null;
        return ($salida);
    }catch(PDOException $e){
        return "Error al insertar el curso: " . $e->getMessage();
    }
}
}//cierre de la clase
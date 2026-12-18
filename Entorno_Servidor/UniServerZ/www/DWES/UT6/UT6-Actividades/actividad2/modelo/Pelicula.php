<?php

class Pelicula{

public function __construct()
{}

public function peliculasDrama ($conexion):string 
{
    $salida="";
    $consulta='SELECT titulo FROM pelicula WHERE genero="drama"';
    $preparada=$conexion->prepare($consulta);
    $preparada->execute();
    $resultado=$preparada->fetchAll(PDO::FETCH_ASSOC);
    if(!empty($resultado)){
        foreach ($resultado as $fila) {
            $salida .= $fila['titulo'] . "<br>";
        }
    }
    else{
        $salida='No hay ninguna película de drama';
    }
    $preparada->closeCursor();
    return ($salida);

}

}

?>
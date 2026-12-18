<?php

class Conexion{

private $conexion;

public function __construct($host,$usuario,$clave,$bd)
{
   $this->conexion=new PDO("mysql:host=$host:3307;dbname=$bd", $usuario, $clave);
}

public function __get($atributo)
  {return $this->$atributo;}


}

?>
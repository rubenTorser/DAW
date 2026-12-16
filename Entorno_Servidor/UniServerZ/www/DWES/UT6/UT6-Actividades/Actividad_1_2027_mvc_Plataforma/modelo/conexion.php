<?php
class  Conexion
{
private $conexion;    

/*public function __construct($host,$usuario,$clave,$bd)
{
try {
   $this->conexion=new mysqli($host,$usuario,$clave,$bd);
}
catch (Exception $e)
{ error_log($e->getMessage()); $_SESSION['errores']="Lo sentimos.En breve estará disponible la aplicación";
	header ('location: ../vista/errores.php');
}
}*/ 

public function __construct($host,$usuario,$clave,$bd)
{
   $this->conexion=new PDO("mysql:host=$host:3307;dbname=$bd", $usuario, $clave);
}

public function __get($atributo)
  {return $this->$atributo;}
}
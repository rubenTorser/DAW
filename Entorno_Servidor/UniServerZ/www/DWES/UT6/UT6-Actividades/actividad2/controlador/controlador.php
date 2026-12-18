<?php
if(isset($_POST['enviar'])){
    if(isset($_POST['consulta'])){
        $consulta = $_POST['consulta'];

        switch($consulta){
            case 'drama':
                $pelicula = new Pelicula();
                $salida = $pelicula->peliculasDrama($conexion);
                break;
            case 'actrices':
                header("location:../vista/actrices.php");
                break;
            case 'nacionalidad':
                header("location:../vista/nacionalidad.php");
                break;
            case 'peliculas_actor':
                header("location:../vista/peliculas_actor.php");
                break;
        }
    }
}

?>
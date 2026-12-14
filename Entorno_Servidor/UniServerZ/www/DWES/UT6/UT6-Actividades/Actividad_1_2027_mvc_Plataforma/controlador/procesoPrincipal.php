<?php
class ProcesoPrincipal

{
    static function procesarFormularioInicio()
    {
    if (empty($_POST))
            header('location: ./vista/FormularioInicio.html');
    }
    
} 
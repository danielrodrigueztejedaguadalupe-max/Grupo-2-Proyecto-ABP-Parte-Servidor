<?php
    require_once 'config/config.php';
    require_once 'Controladores/CJuego.php';

    $controlador = new CJuego();

    $accion = 'inicio';

    if(isset($_GET['accion']) && method_exists($controlador, $_GET['accion'])){
        $accion = $_GET['accion'];
    }

    $datos = $controlador->$accion();

    require_once 'Vistas/'.$controlador->vista.'.php';
?>

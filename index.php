<?php
require_once 'Controller/Controlador.php';

$controlador = new Controlador();

if (isset($_GET['accion']) && $_GET['accion'] == 'nuevo') {
    $controlador->verFormulario();
}
else if (isset($_GET['accion']) && $_GET['accion'] == 'guardar') {
    $controlador->guardar();
}
else if (isset($_GET['accion']) && $_GET['accion'] == 'eliminar') {
    $controlador->eliminar();
}
else {
    $controlador->inicio();
}
?>
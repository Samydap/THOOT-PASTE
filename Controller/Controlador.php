<?php
require_once 'Model/Articulo.php';

class Controlador {
    
    public $modelo;

    public function __construct() {
        $this->modelo = new Articulo();
    }

    public function inicio() {
        $datos = $this->modelo->listar();
        require_once 'Views/Lista.php';
    }

    public function verFormulario() {
        require_once 'Views/Formulario.php';
    }

    public function guardar() {
        $titulo = $_POST['titulo'];
        $autores = $_POST['autores'];
        $anio = $_POST['anio'];
        $fuente = $_POST['fuente'];
        $cadena_busqueda = $_POST['cadena_busqueda'];
        $resumen = $_POST['resumen'];
        $palabras_clave = $_POST['palabras_clave'];
        $lugar = $_POST['lugar'];

        $this->modelo->guardar($titulo, $autores, $anio, $fuente, $cadena_busqueda, $resumen, $palabras_clave, $lugar);
        
        header("Location: index.php");
    }

    public function eliminar() {
        $id = $_GET['id'];
        $this->modelo->eliminar($id);
        header("Location: index.php");
    }
}
?>
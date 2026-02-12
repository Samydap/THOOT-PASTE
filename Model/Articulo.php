<?php
class Articulo {
    private $pdo;

    public function __construct() {
        $this->pdo = new PDO("mysql:host=127.0.0.1;dbname=proyectomvcbase;charset=utf8", "root", "");
    }

    public function listar() {
        $sql = "SELECT * FROM articulos ORDER BY id DESC";
        $resultado = $this->pdo->query($sql);
        return $resultado->fetchAll(PDO::FETCH_OBJ);
    }

    public function guardar($titulo, $autores, $anio, $fuente, $cadena_busqueda, $resumen, $palabras_clave, $lugar) {
        $sql = "INSERT INTO articulos (titulo, autores, anio, fuente, cadena_busqueda, resumen, palabras_clave, lugar) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$titulo, $autores, $anio, $fuente, $cadena_busqueda, $resumen, $palabras_clave, $lugar]);
    }

    public function eliminar($id) {
        $sql = "DELETE FROM articulos WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
    }
}
?>
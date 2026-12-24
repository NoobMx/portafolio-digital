<?php
// Casos técnicos: problemas concretos resueltos (diagnóstico, corrección, resultado).
// Van en su propia franja del portafolio, aparte de los proyectos.
class Caso {
    private $conn;

    public $id_caso;
    public $titulo;
    public $etiqueta;     // "Diagnóstico en producción"
    public $tecnologias;  // "Odoo 17, Python"
    public $descripcion;  // texto plano: párrafos y viñetas ("- ")
    public $orden = 0;    // 1 = primero

    public function __construct($db) {
        $this->conn = $db;
    }

    public function readAll() {
        $query = "SELECT * FROM casos_tecnicos ORDER BY orden ASC, id_caso DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Enlaza los campos que comparten crear y actualizar
    private function enlazarCampos($stmt) {
        $stmt->bindValue(':titulo', $this->titulo);
        $stmt->bindValue(':etiqueta', $this->etiqueta);
        $stmt->bindValue(':tecnologias', $this->tecnologias);
        $stmt->bindValue(':descripcion', $this->descripcion);
        $stmt->bindValue(':orden', (int)$this->orden, PDO::PARAM_INT);
    }

    public function create() {
        $query = "INSERT INTO casos_tecnicos (titulo, etiqueta, tecnologias, descripcion, orden) 
                  VALUES (:titulo, :etiqueta, :tecnologias, :descripcion, :orden)";
        $stmt = $this->conn->prepare($query);
        $this->enlazarCampos($stmt);

        return $stmt->execute();
    }

    public function update() {
        $query = "UPDATE casos_tecnicos 
                  SET titulo = :titulo, etiqueta = :etiqueta, tecnologias = :tecnologias, 
                      descripcion = :descripcion, orden = :orden 
                  WHERE id_caso = :id_caso";
        $stmt = $this->conn->prepare($query);
        $this->enlazarCampos($stmt);
        $stmt->bindValue(':id_caso', (int)$this->id_caso, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function delete() {
        $query = "DELETE FROM casos_tecnicos WHERE id_caso = :id_caso";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':id_caso', (int)$this->id_caso, PDO::PARAM_INT);
        return $stmt->execute();
    }
}

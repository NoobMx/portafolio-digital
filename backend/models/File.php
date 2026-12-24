<?php
class File {
    private $conn;

    // Declaración explícita para PHP 8.2+
    public $id_file;
    public $nombre;
    public $categoria;
    public $formato;
    public $emisor;
    public $fecha_emision;
    public $url;
    public $url_miniatura;
    // Tarjeta y detalle de certificaciones (opcionales)
    public $etiqueta;   // "C2 Proficient", "Curso completado"
    public $resumen;    // texto breve de la tarjeta
    public $duracion;   // "40 horas"
    public $evaluacion; // "76/100"
    public $nivel;      // "C2"

    public function __construct($db) {
        $this->conn = $db;
    }

    public function readAll($categoria = null) {
        if ($categoria) {
            $query = "SELECT * FROM files WHERE categoria = :categoria ORDER BY id_file DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':categoria', $categoria);
        } else {
            $query = "SELECT * FROM files ORDER BY id_file DESC";
            $stmt = $this->conn->prepare($query);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function readOneByCategoria($categoria) {
        $query = "SELECT * FROM files WHERE categoria = :categoria ORDER BY id_file DESC LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':categoria', $categoria);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Enlaza los campos que comparten crear y actualizar
    private function enlazarCampos($stmt) {
        $stmt->bindValue(':nombre', $this->nombre);
        $stmt->bindValue(':categoria', $this->categoria);
        $stmt->bindValue(':formato', $this->formato);
        $stmt->bindValue(':emisor', $this->emisor);
        $stmt->bindValue(':fecha_emision', $this->fecha_emision); // null si no tiene fecha
        $stmt->bindValue(':url', $this->url);
        $stmt->bindValue(':url_miniatura', $this->url_miniatura);
        $stmt->bindValue(':etiqueta', $this->etiqueta);
        $stmt->bindValue(':resumen', $this->resumen);
        $stmt->bindValue(':duracion', $this->duracion);
        $stmt->bindValue(':evaluacion', $this->evaluacion);
        $stmt->bindValue(':nivel', $this->nivel);
    }

    public function create() {
        $query = "INSERT INTO files (nombre, categoria, formato, emisor, fecha_emision, url, url_miniatura, etiqueta, resumen, duracion, evaluacion, nivel) 
                  VALUES (:nombre, :categoria, :formato, :emisor, :fecha_emision, :url, :url_miniatura, :etiqueta, :resumen, :duracion, :evaluacion, :nivel)";
        $stmt = $this->conn->prepare($query);
        $this->enlazarCampos($stmt);

        return $stmt->execute();
    }

    public function update() {
        $query = "UPDATE files 
                  SET nombre = :nombre, categoria = :categoria, formato = :formato, 
                      emisor = :emisor, fecha_emision = :fecha_emision, url = :url, url_miniatura = :url_miniatura, 
                      etiqueta = :etiqueta, resumen = :resumen, duracion = :duracion, evaluacion = :evaluacion, nivel = :nivel 
                  WHERE id_file = :id_file";
        $stmt = $this->conn->prepare($query);
        $this->enlazarCampos($stmt);
        $stmt->bindValue(':id_file', $this->id_file);

        return $stmt->execute();
    }

    public function delete() {
        $query = "DELETE FROM files WHERE id_file = :id_file";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_file', $this->id_file);
        return $stmt->execute();
    }
}

<?php
class Proyecto {
    private $conn;

    // PHP 8.2+ exige declarar las propiedades
    public $id_proyecto;
    public $titulo;
    public $categoria;   // etiqueta de la tarjeta: "Sistema empresarial"
    public $periodo;     // "2025 – 2026"
    public $estado;      // "En producción"
    public $resumen;     // texto breve de la tarjeta
    public $descripcion; // detalle completo: texto con secciones "## Título"
    public $tecnologias;
    public $url_imagen;
    public $url_github;
    public $imagenes = []; // Galería del carrusel (arreglo de URLs, se guarda como JSONB)
    public $orden = 0;     // Posición en el portafolio (1 = primero)

    public function __construct($db) {
        $this->conn = $db;
    }

    // 1. LEER TODOS
    public function readAll() {
        // Primero por orden; si dos proyectos tienen el mismo, el más reciente va antes
        $query = "SELECT * FROM proyectos ORDER BY orden ASC, id_proyecto DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $proyectos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // PostgreSQL regresa el JSONB como texto: lo convertimos a arreglo
        foreach ($proyectos as &$p) {
            $p['imagenes'] = json_decode($p['imagenes'] ?? '[]', true) ?: [];
        }
        return $proyectos;
    }

    // Enlaza los campos que comparten crear y actualizar
    private function enlazarCampos($stmt) {
        $stmt->bindValue(':titulo', $this->titulo);
        $stmt->bindValue(':categoria', $this->categoria);
        $stmt->bindValue(':periodo', $this->periodo);
        $stmt->bindValue(':estado', $this->estado);
        $stmt->bindValue(':resumen', $this->resumen);
        $stmt->bindValue(':descripcion', $this->descripcion);
        $stmt->bindValue(':tecnologias', $this->tecnologias);
        $stmt->bindValue(':url_imagen', $this->url_imagen);
        $stmt->bindValue(':url_github', $this->url_github);
        $stmt->bindValue(':imagenes', json_encode(array_values($this->imagenes)));
        $stmt->bindValue(':orden', (int)$this->orden, PDO::PARAM_INT);
    }

    // 2. CREAR NUEVO
    public function create() {
        $query = "INSERT INTO proyectos (titulo, categoria, periodo, estado, resumen, descripcion, tecnologias, url_imagen, url_github, imagenes, orden) 
                  VALUES (:titulo, :categoria, :periodo, :estado, :resumen, :descripcion, :tecnologias, :url_imagen, :url_github, CAST(:imagenes AS JSONB), :orden)";
        $stmt = $this->conn->prepare($query);
        $this->enlazarCampos($stmt);

        return $stmt->execute();
    }

    // 3. ACTUALIZAR EXISTENTE
    public function update() {
        $query = "UPDATE proyectos 
                  SET titulo = :titulo, categoria = :categoria, periodo = :periodo, estado = :estado, 
                      resumen = :resumen, descripcion = :descripcion, tecnologias = :tecnologias, 
                      url_imagen = :url_imagen, url_github = :url_github, imagenes = CAST(:imagenes AS JSONB), orden = :orden 
                  WHERE id_proyecto = :id_proyecto";
        $stmt = $this->conn->prepare($query);
        $this->enlazarCampos($stmt);
        $stmt->bindValue(':id_proyecto', $this->id_proyecto);

        return $stmt->execute();
    }

    // 4. ELIMINAR
    public function delete() {
        $query = "DELETE FROM proyectos WHERE id_proyecto = :id_proyecto";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_proyecto', $this->id_proyecto);
        return $stmt->execute();
    }
}

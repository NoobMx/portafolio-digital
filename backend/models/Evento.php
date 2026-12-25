<?php
// Bitácora de una oportunidad: cada contacto, entrevista, prueba o respuesta.
class Evento {
    private $conn;

    const TIPOS = ['Correo', 'Llamada', 'Mensaje', 'Entrevista', 'Prueba técnica', 'Respuesta', 'Nota'];

    public $id_evento;
    public $id_oportunidad;
    public $fecha;
    public $tipo;
    public $descripcion;
    public $siguiente_accion;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Bitácora de una oportunidad, de lo más reciente a lo más antiguo
    public function readByOportunidad($idOportunidad) {
        $stmt = $this->conn->prepare("SELECT * FROM seguimiento_eventos WHERE id_oportunidad = :id
                                      ORDER BY fecha DESC, id_evento DESC");
        $stmt->bindValue(':id', (int)$idOportunidad, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create() {
        $stmt = $this->conn->prepare("INSERT INTO seguimiento_eventos (id_oportunidad, fecha, tipo, descripcion, siguiente_accion)
                                      VALUES (:id_oportunidad, :fecha, :tipo, :descripcion, :siguiente_accion)");
        $stmt->bindValue(':id_oportunidad', (int)$this->id_oportunidad, PDO::PARAM_INT);
        $stmt->bindValue(':fecha', $this->fecha);
        $stmt->bindValue(':tipo', $this->tipo);
        $stmt->bindValue(':descripcion', $this->descripcion);
        $stmt->bindValue(':siguiente_accion', $this->siguiente_accion);
        return $stmt->execute();
    }

    public function delete() {
        $stmt = $this->conn->prepare("DELETE FROM seguimiento_eventos WHERE id_evento = :id_evento");
        $stmt->bindValue(':id_evento', (int)$this->id_evento, PDO::PARAM_INT);
        return $stmt->execute();
    }
}

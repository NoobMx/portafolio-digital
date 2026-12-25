<?php
// Empresas objetivo del seguimiento laboral (módulo privado del admin).
class Empresa {
    private $conn;

    const CLASIFICACIONES = ['A', 'B', 'C'];
    const CAMPOS = ['nombre', 'sitio_web', 'sector', 'ubicacion', 'clasificacion', 'canal_contacto',
                    'contacto_nombre', 'contacto_puesto', 'contacto_email', 'contacto_telefono', 'notas'];

    public $id_empresa;
    public $datos = [];   // campo => valor, con las llaves de CAMPOS

    public function __construct($db) {
        $this->conn = $db;
    }

    // Cada empresa llega con el número de oportunidades y el estado de la más reciente
    public function readAll() {
        $query = "SELECT e.*,
                         (SELECT COUNT(*) FROM oportunidades o WHERE o.id_empresa = e.id_empresa) AS total_oportunidades,
                         (SELECT o.estado FROM oportunidades o WHERE o.id_empresa = e.id_empresa
                           ORDER BY o.actualizado_en DESC, o.id_oportunidad DESC LIMIT 1) AS estado_reciente
                  FROM empresas e
                  ORDER BY e.clasificacion ASC, e.nombre ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function exists($id) {
        $stmt = $this->conn->prepare("SELECT 1 FROM empresas WHERE id_empresa = :id");
        $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
        $stmt->execute();
        return (bool)$stmt->fetchColumn();
    }

    private function enlazarCampos($stmt) {
        foreach (self::CAMPOS as $campo) {
            $stmt->bindValue(':' . $campo, $this->datos[$campo] ?? null);
        }
    }

    public function create() {
        $columnas = implode(', ', self::CAMPOS);
        $marcas = ':' . implode(', :', self::CAMPOS);
        $stmt = $this->conn->prepare("INSERT INTO empresas ($columnas) VALUES ($marcas)");
        $this->enlazarCampos($stmt);
        return $stmt->execute();
    }

    public function update() {
        $asignaciones = implode(', ', array_map(fn($c) => "$c = :$c", self::CAMPOS));
        $stmt = $this->conn->prepare("UPDATE empresas SET $asignaciones WHERE id_empresa = :id_empresa");
        $this->enlazarCampos($stmt);
        $stmt->bindValue(':id_empresa', (int)$this->id_empresa, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // Borra también sus oportunidades y la bitácora de cada una (ON DELETE CASCADE)
    public function delete() {
        $stmt = $this->conn->prepare("DELETE FROM empresas WHERE id_empresa = :id_empresa");
        $stmt->bindValue(':id_empresa', (int)$this->id_empresa, PDO::PARAM_INT);
        return $stmt->execute();
    }
}

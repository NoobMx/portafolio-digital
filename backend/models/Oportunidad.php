<?php
// Oportunidades (vacantes o procesos) de cada empresa del seguimiento laboral.
class Oportunidad {
    private $conn;

    const ESTADOS = ['Identificada', 'Investigando', 'Contactada', 'Postulada', 'Entrevista',
                     'Evaluación técnica', 'Oferta', 'Rechazada', 'Descartada', 'Sin respuesta'];
    const MODALIDADES = ['Presencial', 'Híbrido', 'Remoto'];
    const TIPOS_SALARIO = ['bruto', 'neto'];
    const CAMPOS = ['id_empresa', 'puesto', 'descripcion', 'url_vacante', 'salario_min', 'salario_max',
                    'salario_tipo', 'modalidad', 'ubicacion', 'fuente', 'estado',
                    'fecha_postulacion', 'proximo_seguimiento'];

    public $id_oportunidad;
    public $datos = [];   // campo => valor, con las llaves de CAMPOS

    public function __construct($db) {
        $this->conn = $db;
    }

    // Cada oportunidad llega con los datos de su empresa y un resumen de su bitácora
    public function readAll() {
        $query = "SELECT o.*, e.nombre AS empresa, e.clasificacion,
                         (SELECT COUNT(*) FROM seguimiento_eventos s WHERE s.id_oportunidad = o.id_oportunidad) AS total_eventos,
                         (SELECT COUNT(*) FROM seguimiento_eventos s WHERE s.id_oportunidad = o.id_oportunidad AND s.tipo = 'Entrevista') AS total_entrevistas,
                         (SELECT s.siguiente_accion FROM seguimiento_eventos s
                           WHERE s.id_oportunidad = o.id_oportunidad AND s.siguiente_accion IS NOT NULL
                           ORDER BY s.fecha DESC, s.id_evento DESC LIMIT 1) AS siguiente_accion
                  FROM oportunidades o
                  JOIN empresas e ON e.id_empresa = o.id_empresa
                  ORDER BY o.actualizado_en DESC, o.id_oportunidad DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function exists($id) {
        $stmt = $this->conn->prepare("SELECT 1 FROM oportunidades WHERE id_oportunidad = :id");
        $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
        $stmt->execute();
        return (bool)$stmt->fetchColumn();
    }

    private function enlazarCampos($stmt) {
        foreach (self::CAMPOS as $campo) {
            $valor = $this->datos[$campo] ?? null;
            if ($campo === 'id_empresa') {
                $stmt->bindValue(':id_empresa', (int)$valor, PDO::PARAM_INT);
            } else {
                $stmt->bindValue(':' . $campo, $valor !== null ? (string)$valor : null,
                                 $valor !== null ? PDO::PARAM_STR : PDO::PARAM_NULL);
            }
        }
    }

    public function create() {
        $columnas = implode(', ', self::CAMPOS);
        $marcas = ':' . implode(', :', self::CAMPOS);
        $stmt = $this->conn->prepare("INSERT INTO oportunidades ($columnas) VALUES ($marcas)");
        $this->enlazarCampos($stmt);
        return $stmt->execute();
    }

    public function update() {
        $asignaciones = implode(', ', array_map(fn($c) => "$c = :$c", self::CAMPOS));
        $stmt = $this->conn->prepare("UPDATE oportunidades SET $asignaciones, actualizado_en = NOW()
                                      WHERE id_oportunidad = :id_oportunidad");
        $this->enlazarCampos($stmt);
        $stmt->bindValue(':id_oportunidad', (int)$this->id_oportunidad, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // Al registrar una actividad se puede mover el estado y la fecha del próximo seguimiento.
    // $cambios: ['estado' => ..., 'proximo_seguimiento' => ..., 'fecha_postulacion' => ...]; solo se tocan las llaves presentes.
    // 'fecha_postulacion' solo se guarda si la oportunidad aún no tenía una.
    public function actualizarAvance($id, $cambios) {
        $partes = ['actualizado_en = NOW()'];
        if (array_key_exists('estado', $cambios)) $partes[] = 'estado = :estado';
        if (array_key_exists('proximo_seguimiento', $cambios)) $partes[] = 'proximo_seguimiento = :proximo_seguimiento';
        if (array_key_exists('fecha_postulacion', $cambios)) $partes[] = 'fecha_postulacion = COALESCE(fecha_postulacion, :fecha_postulacion)';

        $stmt = $this->conn->prepare("UPDATE oportunidades SET " . implode(', ', $partes) . " WHERE id_oportunidad = :id");
        if (array_key_exists('estado', $cambios)) $stmt->bindValue(':estado', $cambios['estado']);
        if (array_key_exists('proximo_seguimiento', $cambios)) $stmt->bindValue(':proximo_seguimiento', $cambios['proximo_seguimiento']);
        if (array_key_exists('fecha_postulacion', $cambios)) $stmt->bindValue(':fecha_postulacion', $cambios['fecha_postulacion']);
        $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // Borra también su bitácora (ON DELETE CASCADE)
    public function delete() {
        $stmt = $this->conn->prepare("DELETE FROM oportunidades WHERE id_oportunidad = :id_oportunidad");
        $stmt->bindValue(':id_oportunidad', (int)$this->id_oportunidad, PDO::PARAM_INT);
        return $stmt->execute();
    }
}

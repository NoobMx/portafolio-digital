<?php
// Seguimiento laboral · bitácora de cada oportunidad (módulo privado del admin).
// PENDIENTE: este endpoint debe exigir autenticación antes de guardar datos reales en producción.
require_once __DIR__ . '/../config/entrada.php';
cabecerasApi();
require_once __DIR__ . '/../config/auth.php';
requerirAuth();

require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../models/Oportunidad.php';
require_once __DIR__ . '/../models/Evento.php';

$database = new DataBase();
$db = $database->getConnection();
$evento = new Evento($db);

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $idOportunidad = $_GET['id_oportunidad'] ?? null;
    if (!$idOportunidad) {
        responder(false, ["message" => "Falta el parámetro id_oportunidad."]);
    }
    responder(true, ["data" => $evento->readByOportunidad($idOportunidad)]);
}

$data = cuerpoJson();

// Registrar una actividad. Opcionalmente mueve el estado de la oportunidad ("estado")
// y la fecha del próximo seguimiento ("proximo_seguimiento"; vacío = quitarla).
if ($method === 'POST') {
    $oportunidad = new Oportunidad($db);
    $tipo = opcionValida($data['tipo'] ?? '', Evento::TIPOS);

    if (empty($data['id_oportunidad']) || $tipo === null) {
        responder(false, ["message" => "Oportunidad y Tipo de actividad son requeridos."]);
    }
    if (!$oportunidad->exists($data['id_oportunidad'])) {
        responder(false, ["message" => "La oportunidad ya no existe."]);
    }

    $evento->id_oportunidad = (int)$data['id_oportunidad'];
    $evento->fecha = fechaONull($data['fecha'] ?? '') ?? date('Y-m-d');
    $evento->tipo = $tipo;
    $evento->descripcion = textoONull($data['descripcion'] ?? '');
    $evento->siguiente_accion = textoONull($data['siguiente_accion'] ?? '');

    $cambios = [];
    $estado = opcionValida($data['estado'] ?? '', Oportunidad::ESTADOS);
    if ($estado !== null) $cambios['estado'] = $estado;
    // Al pasar a "Postulada" se anota la fecha de postulación si todavía no había una
    if ($estado === 'Postulada') $cambios['fecha_postulacion'] = $evento->fecha;
    if (array_key_exists('proximo_seguimiento', $data)) {
        $cambios['proximo_seguimiento'] = fechaONull($data['proximo_seguimiento']);
    }

    $db->beginTransaction();
    $ok = $evento->create() && $oportunidad->actualizarAvance($evento->id_oportunidad, $cambios);
    $ok ? $db->commit() : $db->rollBack();

    responder($ok, ["message" => $ok ? "Actividad registrada." : "Error al registrar la actividad."]);
}

if ($method === 'DELETE') {
    $id = $_GET['id'] ?? null;
    if (!$id) {
        responder(false, ["message" => "ID no proporcionado."]);
    }
    $evento->id_evento = (int)$id;
    $ok = $evento->delete();
    responder($ok, ["message" => $ok ? "Actividad eliminada." : "No se pudo eliminar la actividad."]);
}

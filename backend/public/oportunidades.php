<?php
// Seguimiento laboral · oportunidades de cada empresa (módulo privado del admin).
// PENDIENTE: este endpoint debe exigir autenticación antes de guardar datos reales en producción.
require_once __DIR__ . '/../config/entrada.php';
cabecerasApi();
require_once __DIR__ . '/../config/auth.php';
requerirAuth();

require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../models/Empresa.php';
require_once __DIR__ . '/../models/Oportunidad.php';

$database = new DataBase();
$db = $database->getConnection();
$oportunidad = new Oportunidad($db);

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    responder(true, ["data" => $oportunidad->readAll()]);
}

$data = cuerpoJson();

if ($method === 'POST' || $method === 'PUT') {
    if (empty($data['id_empresa']) || textoONull($data['puesto'] ?? '') === null) {
        responder(false, ["message" => "Empresa y Puesto son requeridos."]);
    }
    if ($method === 'PUT' && empty($data['id_oportunidad'])) {
        responder(false, ["message" => "ID requerido para actualizar."]);
    }
    if (!(new Empresa($db))->exists($data['id_empresa'])) {
        responder(false, ["message" => "La empresa seleccionada ya no existe."]);
    }

    $salarioMin = numeroONull($data['salario_min'] ?? null);
    $salarioMax = numeroONull($data['salario_max'] ?? null);
    if ($salarioMin !== null && $salarioMax !== null && $salarioMin > $salarioMax) {
        responder(false, ["message" => "El salario mínimo no puede ser mayor que el máximo."]);
    }

    $oportunidad->datos = [
        'id_empresa'          => (int)$data['id_empresa'],
        'puesto'              => textoONull($data['puesto'], 150),
        'descripcion'         => textoONull($data['descripcion'] ?? ''),
        'url_vacante'         => textoONull($data['url_vacante'] ?? ''),
        'salario_min'         => $salarioMin,
        'salario_max'         => $salarioMax,
        'salario_tipo'        => opcionValida($data['salario_tipo'] ?? '', Oportunidad::TIPOS_SALARIO),
        'modalidad'           => opcionValida($data['modalidad'] ?? '', Oportunidad::MODALIDADES),
        'ubicacion'           => textoONull($data['ubicacion'] ?? '', 120),
        'fuente'              => textoONull($data['fuente'] ?? '', 80),
        'estado'              => opcionValida($data['estado'] ?? '', Oportunidad::ESTADOS, 'Identificada'),
        'fecha_postulacion'   => fechaONull($data['fecha_postulacion'] ?? ''),
        'proximo_seguimiento' => fechaONull($data['proximo_seguimiento'] ?? ''),
    ];

    if ($method === 'POST') {
        $ok = $oportunidad->create();
        responder($ok, ["message" => $ok ? "Oportunidad registrada." : "Error al guardar la oportunidad."]);
    }

    $oportunidad->id_oportunidad = (int)$data['id_oportunidad'];
    $ok = $oportunidad->update();
    responder($ok, ["message" => $ok ? "Oportunidad actualizada." : "Error al actualizar la oportunidad."]);
}

if ($method === 'DELETE') {
    $id = $_GET['id'] ?? null;
    if (!$id) {
        responder(false, ["message" => "ID no proporcionado."]);
    }
    $oportunidad->id_oportunidad = (int)$id;
    $ok = $oportunidad->delete();
    responder($ok, ["message" => $ok ? "Oportunidad eliminada junto con su bitácora." : "No se pudo eliminar la oportunidad."]);
}

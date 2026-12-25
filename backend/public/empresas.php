<?php
// Seguimiento laboral · empresas objetivo (módulo privado del admin).
// PENDIENTE: este endpoint debe exigir autenticación antes de guardar datos reales en producción.
require_once __DIR__ . '/../config/entrada.php';
cabecerasApi();
require_once __DIR__ . '/../config/auth.php';
requerirAuth();

require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../models/Empresa.php';

$database = new DataBase();
$db = $database->getConnection();
$empresa = new Empresa($db);

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    responder(true, ["data" => $empresa->readAll()]);
}

$data = cuerpoJson();

if ($method === 'POST' || $method === 'PUT') {
    if (textoONull($data['nombre'] ?? '') === null) {
        responder(false, ["message" => "El nombre de la empresa es requerido."]);
    }
    if ($method === 'PUT' && empty($data['id_empresa'])) {
        responder(false, ["message" => "ID requerido para actualizar."]);
    }

    $empresa->datos = [
        'nombre'            => textoONull($data['nombre'], 150),
        'sitio_web'         => textoONull($data['sitio_web'] ?? '', 255),
        'sector'            => textoONull($data['sector'] ?? '', 100),
        'ubicacion'         => textoONull($data['ubicacion'] ?? '', 120),
        'clasificacion'     => opcionValida($data['clasificacion'] ?? '', Empresa::CLASIFICACIONES, 'B'),
        'canal_contacto'    => textoONull($data['canal_contacto'] ?? '', 80),
        'contacto_nombre'   => textoONull($data['contacto_nombre'] ?? '', 120),
        'contacto_puesto'   => textoONull($data['contacto_puesto'] ?? '', 120),
        'contacto_email'    => textoONull($data['contacto_email'] ?? '', 150),
        'contacto_telefono' => textoONull($data['contacto_telefono'] ?? '', 40),
        'notas'             => textoONull($data['notas'] ?? ''),
    ];

    if ($method === 'POST') {
        $ok = $empresa->create();
        responder($ok, ["message" => $ok ? "Empresa registrada." : "Error al guardar la empresa."]);
    }

    $empresa->id_empresa = (int)$data['id_empresa'];
    $ok = $empresa->update();
    responder($ok, ["message" => $ok ? "Empresa actualizada." : "Error al actualizar la empresa."]);
}

if ($method === 'DELETE') {
    $id = $_GET['id'] ?? null;
    if (!$id) {
        responder(false, ["message" => "ID no proporcionado."]);
    }
    $empresa->id_empresa = (int)$id;
    $ok = $empresa->delete();
    responder($ok, ["message" => $ok ? "Empresa eliminada junto con sus oportunidades." : "No se pudo eliminar la empresa."]);
}

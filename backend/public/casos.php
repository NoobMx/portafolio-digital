<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../models/Caso.php';

$database = new DataBase();
$db = $database->getConnection();
$caso = new Caso($db);

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    echo json_encode(["success" => true, "data" => $caso->readAll()]);
    exit;
}

requerirAuth();
$data = json_decode(file_get_contents("php://input"), true) ?? [];

// Texto opcional: recortado y con longitud máxima (las columnas tienen límite)
function textoCorto($valor, $max) {
    $texto = trim((string)($valor ?? ''));
    return function_exists('mb_substr') ? mb_substr($texto, 0, $max) : substr($texto, 0, $max);
}

// Llena el modelo con los datos del formulario (crear y actualizar)
function llenarCaso($caso, $data) {
    $caso->titulo = textoCorto($data['titulo'], 150);
    $caso->etiqueta = textoCorto($data['etiqueta'] ?? '', 60);
    $caso->tecnologias = textoCorto($data['tecnologias'] ?? '', 150);
    $caso->descripcion = trim((string)$data['descripcion']);
    $caso->orden = max(0, (int)($data['orden'] ?? 0));
}

if ($method === 'POST' || $method === 'PUT') {
    if (empty($data['titulo']) || empty($data['descripcion'])) {
        echo json_encode(["success" => false, "message" => "Título y Descripción son requeridos."]);
        exit;
    }
    if ($method === 'PUT' && empty($data['id_caso'])) {
        echo json_encode(["success" => false, "message" => "ID requerido para actualizar."]);
        exit;
    }

    llenarCaso($caso, $data);

    if ($method === 'POST') {
        $ok = $caso->create();
        $mensaje = $ok ? "Caso creado exitosamente." : "Error al guardar el caso.";
    } else {
        $caso->id_caso = (int)$data['id_caso'];
        $ok = $caso->update();
        $mensaje = $ok ? "Caso actualizado exitosamente." : "Error al actualizar el caso.";
    }
    echo json_encode(["success" => $ok, "message" => $mensaje]);
    exit;
}

if ($method === 'DELETE') {
    $id = $_GET['id'] ?? null;

    if (!$id) {
        echo json_encode(["success" => false, "message" => "ID no proporcionado."]);
        exit;
    }

    $caso->id_caso = (int)$id;

    if ($caso->delete()) {
        echo json_encode(["success" => true, "message" => "Caso eliminado correctamente."]);
    } else {
        echo json_encode(["success" => false, "message" => "No se pudo eliminar el caso."]);
    }
    exit;
}

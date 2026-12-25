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
require_once __DIR__ . '/../models/File.php';

$database = new DataBase();
#$db = $database->connect();
$db = $database->getConnection();
$fileModel = new File($db);

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $categoria = $_GET['categoria'] ?? null;
    $single = $_GET['single'] ?? false;

    if ($single && $categoria) {
        $data = $fileModel->readOneByCategoria($categoria);
        echo json_encode(["success" => true, "data" => $data]);
    } else {
        $data = $fileModel->readAll($categoria);
        echo json_encode(["success" => true, "data" => $data]);
    }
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
function llenarArchivo($fileModel, $data) {
    $fileModel->nombre = textoCorto($data['nombre'], 150);
    $fileModel->categoria = $data['categoria'];
    $fileModel->formato = $data['formato'] ?? 'pdf';
    $fileModel->emisor = textoCorto($data['emisor'] ?? '', 100);
    $fileModel->fecha_emision = !empty($data['fecha_emision']) ? $data['fecha_emision'] : null; // sin fecha se guarda NULL
    $fileModel->url = trim((string)($data['url'] ?? ''));
    $fileModel->url_miniatura = $data['url_miniatura'] ?? '';
    $fileModel->etiqueta = textoCorto($data['etiqueta'] ?? '', 60);
    $fileModel->resumen = trim((string)($data['resumen'] ?? ''));
    $fileModel->duracion = textoCorto($data['duracion'] ?? '', 60);
    $fileModel->evaluacion = textoCorto($data['evaluacion'] ?? '', 100);
    $fileModel->nivel = textoCorto($data['nivel'] ?? '', 60);
    $fileModel->tipo_credencial = textoCorto($data['tipo_credencial'] ?? '', 40);
    $fileModel->area = textoCorto($data['area'] ?? '', 60);
    $fileModel->descripcion = trim((string)($data['descripcion'] ?? ''));
    $fileModel->fecha_inicio = !empty($data['fecha_inicio']) ? $data['fecha_inicio'] : null;
    $fileModel->fecha_fin = !empty($data['fecha_fin']) ? $data['fecha_fin'] : null;
    $fileModel->url_verificacion = trim((string)($data['url_verificacion'] ?? ''));
}

// El CV y la foto de perfil no sirven sin enlace; una credencial puede publicarse
// antes de tener su documento digitalizado.
function faltaUrl($data) {
    $opcional = in_array($data['categoria'] ?? '', ['certificacion', 'reconocimiento'], true);
    return empty($data['url']) && !$opcional;
}

if ($method === 'POST') {
    if (empty($data['nombre']) || empty($data['categoria']) || faltaUrl($data)) {
        echo json_encode(["success" => false, "message" => "Nombre, Categoría y URL son requeridos."]);
        exit;
    }

    llenarArchivo($fileModel, $data);

    if ($fileModel->create()) {
        echo json_encode(["success" => true, "message" => "Archivo guardado exitosamente."]);
    } else {
        echo json_encode(["success" => false, "message" => "Error al guardar el archivo."]);
    }
    exit;
}

if ($method === 'PUT') {
    if (empty($data['id_file']) || empty($data['nombre']) || empty($data['categoria']) || faltaUrl($data)) {
        echo json_encode(["success" => false, "message" => "ID, Nombre, Categoría y URL son requeridos para actualizar."]);
        exit;
    }

    $fileModel->id_file = $data['id_file'];
    llenarArchivo($fileModel, $data);

    if ($fileModel->update()) {
        echo json_encode(["success" => true, "message" => "Archivo actualizado exitosamente."]);
    } else {
        echo json_encode(["success" => false, "message" => "Error al actualizar el archivo."]);
    }
    exit;
}

if ($method === 'DELETE') {
    $id = $_GET['id'] ?? null;

    if (!$id) {
        echo json_encode(["success" => false, "message" => "ID no proporcionado."]);
        exit;
    }

    $fileModel->id_file = $id;

    if ($fileModel->delete()) {
        echo json_encode(["success" => true, "message" => "Archivo eliminado correctamente."]);
    } else {
        echo json_encode(["success" => false, "message" => "No se pudo eliminar el archivo."]);
    }
    exit;
}
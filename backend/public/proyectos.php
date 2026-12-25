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
require_once __DIR__ . '/../models/Proyecto.php';

$database = new DataBase();
#$db = $database->connect();
$db = $database->getConnection();
$proyecto = new Proyecto($db);

$method = $_SERVER['REQUEST_METHOD'];

// Limpia la galería: solo URLs de texto, sin vacíos ni repetidas
function limpiarImagenes($lista) {
    if (!is_array($lista)) return [];
    $urls = array_map(fn($u) => is_string($u) ? trim($u) : '', $lista);
    return array_values(array_unique(array_filter($urls)));
}

if ($method === 'GET') {
    echo json_encode(["success" => true, "data" => $proyecto->readAll()]);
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
function llenarProyecto($proyecto, $data) {
    $proyecto->titulo = textoCorto($data['titulo'], 100);
    $proyecto->categoria = textoCorto($data['categoria'] ?? '', 60);
    $proyecto->periodo = textoCorto($data['periodo'] ?? '', 60);
    $proyecto->estado = textoCorto($data['estado'] ?? '', 40);
    $proyecto->resumen = trim((string)($data['resumen'] ?? ''));
    $proyecto->descripcion = (string)($data['descripcion'] ?? '');
    $proyecto->tecnologias = textoCorto($data['tecnologias'] ?? '', 150);
    $proyecto->url_imagen = !empty($data['url_imagen']) ? $data['url_imagen'] : '';
    $proyecto->url_github = $data['url_github'] ?? '';
    $proyecto->imagenes = limpiarImagenes($data['imagenes'] ?? []);
    $proyecto->orden = max(0, (int)($data['orden'] ?? 0));
}

if ($method === 'POST') {
    if (empty($data['titulo']) || empty($data['tecnologias'])) {
        echo json_encode(["success" => false, "message" => "Título y Tecnologías son requeridos."]);
        exit;
    }
    
    llenarProyecto($proyecto, $data);

    if ($proyecto->create()) {
        echo json_encode(["success" => true, "message" => "Proyecto creado exitosamente."]);
    } else {
        echo json_encode(["success" => false, "message" => "Error al guardar en la base de datos."]);
    }
    exit;
}

if ($method === 'PUT') {
    if (empty($data['id_proyecto']) || empty($data['titulo'])) {
        echo json_encode(["success" => false, "message" => "ID y Título son requeridos para actualizar."]);
        exit;
    }

    $proyecto->id_proyecto = $data['id_proyecto'];
    llenarProyecto($proyecto, $data);

    if ($proyecto->update()) {
        echo json_encode(["success" => true, "message" => "Proyecto actualizado exitosamente."]);
    } else {
        echo json_encode(["success" => false, "message" => "Error al actualizar el proyecto."]);
    }
    exit;
}

if ($method === 'DELETE') {
    $id = $_GET['id'] ?? null;

    if (!$id) {
        echo json_encode(["success" => false, "message" => "ID no proporcionado."]);
        exit;
    }

    $proyecto->id_proyecto = $id;

    if ($proyecto->delete()) {
        echo json_encode(["success" => true, "message" => "Proyecto eliminado correctamente."]);
    } else {
        echo json_encode(["success" => false, "message" => "No se pudo eliminar el proyecto."]);
    }
    exit;
}
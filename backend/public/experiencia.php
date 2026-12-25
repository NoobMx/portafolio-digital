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
require_once __DIR__ . '/../models/Experiencia.php';

$database = new DataBase();
#$db = $database->connect();
$db = $database->getConnection();
$experiencia = new Experiencia($db);

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // Si nos pasan un ID por la URL, buscamos solo ese registro
    if (isset($_GET['id'])) {
        $experiencia->id_experiencia = $_GET['id'];
        $resultado = $experiencia->readOne();
        
        if ($resultado) {
            echo json_encode(["success" => true, "data" => $resultado]);
        } else {
            echo json_encode(["success" => false, "message" => "Registro no encontrado."]);
        }
    } else {
        // Si no hay ID, devolvemos todos los registros
        echo json_encode(["success" => true, "data" => $experiencia->readAll()]);
    }
    exit;
}

requerirAuth();
$data = json_decode(file_get_contents("php://input"), true) ?? [];

// El admin manda editar/eliminar como POST con "_method" (PUT o DELETE)
if ($method === 'POST' && !empty($data['_method'])) {
    $method = strtoupper($data['_method']);
}

// Llena el modelo con los datos del formulario (crear y actualizar)
function llenarExperiencia($experiencia, $data) {
    $experiencia->tipo = $data['tipo'] ?? 'experiencia';
    $experiencia->titulo = $data['titulo'];
    $experiencia->institucion_empresa = $data['institucion_empresa'];
    $experiencia->fecha_inicio = $data['fecha_inicio'];
    $experiencia->fecha_fin = !empty($data['fecha_fin']) ? $data['fecha_fin'] : null;
    $experiencia->descripcion = $data['descripcion'] ?? '';
    $experiencia->actual = !empty($data['actual']);
    $experiencia->orden = isset($data['orden']) ? (int)$data['orden'] : 0;
}

if ($method === 'PUT') {
    if (empty($data['id_experiencia']) || empty($data['titulo']) || empty($data['institucion_empresa'])) {
        echo json_encode(["success" => false, "message" => "ID, Título y Empresa/Institución son requeridos para actualizar."]);
        exit;
    }
    $experiencia->id_experiencia = (int)$data['id_experiencia'];
    llenarExperiencia($experiencia, $data);

    if ($experiencia->update()) {
        echo json_encode(["success" => true, "message" => "Registro actualizado exitosamente."]);
    } else {
        echo json_encode(["success" => false, "message" => "Error al actualizar."]);
    }
    exit;
}

if ($method === 'DELETE') {
    $id = $data['id_experiencia'] ?? ($_GET['id'] ?? null);
    if (!$id) {
        echo json_encode(["success" => false, "message" => "ID no proporcionado."]);
        exit;
    }
    $experiencia->id_experiencia = (int)$id;

    if ($experiencia->delete()) {
        echo json_encode(["success" => true, "message" => "Registro eliminado correctamente."]);
    } else {
        echo json_encode(["success" => false, "message" => "No se pudo eliminar el registro."]);
    }
    exit;
}

if ($method === 'POST') {
    if (empty($data['titulo']) || empty($data['institucion_empresa'])) {
        echo json_encode(["success" => false, "message" => "Título y Empresa/Institución son requeridos."]);
        exit;
    }
    
    llenarExperiencia($experiencia, $data);

    if ($experiencia->create()) {
        echo json_encode(["success" => true, "message" => "Registro guardado exitosamente."]);
    } else {
        echo json_encode(["success" => false, "message" => "Error al guardar."]);
    }
    exit;
}
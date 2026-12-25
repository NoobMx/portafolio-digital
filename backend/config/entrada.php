<?php
// Funciones compartidas por los endpoints del seguimiento laboral
// (empresas.php, oportunidades.php, eventos.php): cabeceras, lectura y limpieza de datos.

function cabecerasApi() {
    header('Content-Type: application/json');
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
    header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");

    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit;
    }
}

function responder($success, $extra = []) {
    echo json_encode(array_merge(["success" => $success], $extra));
    exit;
}

function cuerpoJson() {
    return json_decode(file_get_contents("php://input"), true) ?? [];
}

// Texto opcional: recortado y con longitud máxima. Vacío se guarda como NULL.
function textoONull($valor, $max = null) {
    $texto = trim((string)($valor ?? ''));
    if ($texto === '') return null;
    if ($max === null) return $texto;
    return function_exists('mb_substr') ? mb_substr($texto, 0, $max) : substr($texto, 0, $max);
}

// Fecha "AAAA-MM-DD" válida o NULL
function fechaONull($valor) {
    $texto = trim((string)($valor ?? ''));
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $texto, $p)) return null;
    return checkdate((int)$p[2], (int)$p[3], (int)$p[1]) ? $texto : null;
}

// Número no negativo o NULL
function numeroONull($valor) {
    if ($valor === null || $valor === '' || !is_numeric($valor)) return null;
    return max(0, round((float)$valor, 2));
}

// Devuelve el valor si está en la lista permitida; si no, el valor por defecto
function opcionValida($valor, $permitidos, $porDefecto = null) {
    $texto = trim((string)($valor ?? ''));
    return in_array($texto, $permitidos, true) ? $texto : $porDefecto;
}

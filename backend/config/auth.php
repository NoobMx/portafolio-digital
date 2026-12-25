<?php
// Autenticación de la API con JWT (HS256), sin librerías externas.
// - crearToken():   lo usa el login para entregar el token.
// - requerirAuth(): lo llaman los endpoints privados; si el token falta o no es válido, responde 401 y termina.

const JWT_HORAS_VIGENCIA = 8;

// Clave con la que se firman los tokens: variable JWT_SECRET en Railway, 'jwt_secret' en config/local.php
function claveJwt() {
    $clave = getenv('JWT_SECRET');
    if (!$clave) {
        $local = file_exists(__DIR__ . '/local.php') ? require __DIR__ . '/local.php' : [];
        $clave = $local['jwt_secret'] ?? '';
    }
    if (strlen($clave) < 32) {
        error_log('JWT_SECRET no está configurada o tiene menos de 32 caracteres.');
        http_response_code(500);
        echo json_encode(["success" => false, "message" => "El servidor no está configurado para iniciar sesión."]);
        exit;
    }
    return $clave;
}

function base64UrlCodificar($datos) {
    return rtrim(strtr(base64_encode($datos), '+/', '-_'), '=');
}

function base64UrlDecodificar($texto) {
    return base64_decode(strtr($texto, '-_', '+/'), true);
}

function firmarJwt($contenido) {
    return base64UrlCodificar(hash_hmac('sha256', $contenido, claveJwt(), true));
}

// Token = encabezado.datos.firma  (cada parte en base64url)
function crearToken($idUsuario, $nickname) {
    $encabezado = base64UrlCodificar(json_encode(['alg' => 'HS256', 'typ' => 'JWT']));
    $datos = base64UrlCodificar(json_encode([
        'sub'      => (int)$idUsuario,
        'nickname' => $nickname,
        'iat'      => time(),
        'exp'      => time() + JWT_HORAS_VIGENCIA * 3600,
    ]));
    return "$encabezado.$datos." . firmarJwt("$encabezado.$datos");
}

// Devuelve los datos del token si la firma es correcta y no ha vencido; si no, null
function validarToken($token) {
    $partes = explode('.', (string)$token);
    if (count($partes) !== 3) return null;
    [$encabezado, $datos, $firma] = $partes;

    // Solo se acepta HS256: evita tokens que declaren "alg: none" u otro algoritmo
    $cabecera = json_decode((string)base64UrlDecodificar($encabezado), true);
    if (($cabecera['alg'] ?? '') !== 'HS256') return null;

    // hash_equals compara en tiempo constante (no revela cuántos caracteres coinciden)
    if (!hash_equals(firmarJwt("$encabezado.$datos"), $firma)) return null;

    $contenido = json_decode((string)base64UrlDecodificar($datos), true);
    if (!is_array($contenido) || ($contenido['exp'] ?? 0) < time()) return null;

    return $contenido;
}

// Lee "Authorization: Bearer <token>". Según el servidor, la cabecera llega en un lugar distinto.
function tokenDeLaPeticion() {
    $cabecera = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
    if ($cabecera === '' && function_exists('getallheaders')) {
        foreach (getallheaders() as $nombre => $valor) {
            if (strcasecmp($nombre, 'Authorization') === 0) $cabecera = $valor;
        }
    }
    return preg_match('/^Bearer\s+(\S+)$/i', trim($cabecera), $m) ? $m[1] : null;
}

// Corta la petición con 401 si no trae un token válido. Devuelve los datos del token.
function requerirAuth() {
    $token = tokenDeLaPeticion();
    $contenido = $token ? validarToken($token) : null;
    if (!$contenido) {
        http_response_code(401);
        echo json_encode(["success" => false, "message" => "Sesión no válida o vencida. Inicia sesión de nuevo."]);
        exit;
    }
    return $contenido;
}
<?php

class DataBase {
    private $host;
    private $port;
    private $db_name;
    private $username;
    private $password;
    public $conn;

    // Railway usa sus variables de entorno; en local se lee config/local.php (no se sube a Git)
    public function __construct() {
        $local = file_exists(__DIR__ . '/local.php') ? require __DIR__ . '/local.php' : [];

        $this->host     = getenv('PGHOST')     ?: ($local['host']     ?? 'localhost');
        $this->port     = getenv('PGPORT')     ?: ($local['port']     ?? '5432');
        $this->db_name  = getenv('PGDATABASE') ?: ($local['db_name']  ?? '');
        $this->username = getenv('PGUSER')     ?: ($local['username'] ?? 'postgres');
        $this->password = getenv('PGPASSWORD') ?: ($local['password'] ?? '');
    }

    public function getConnection() {
        $this->conn = null;
        $dsn = "pgsql:host=" . $this->host . ";port=" . $this->port . ";dbname=" . $this->db_name;

        // Railway Free: Postgres se duerme sin tráfico y tarda unos segundos en despertar.
        // En lugar de fallar al primer rechazo, reintentamos durante ~20 segundos.
        $intentos = 10;
        $espera   = 2; // segundos entre intentos

        for ($i = 1; $i <= $intentos; $i++) {
            try {
                $this->conn = new PDO($dsn, $this->username, $this->password, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_TIMEOUT => 5,
                ]);
                return $this->conn;
            } catch (PDOException $exception) {
                // Contraseña o BD incorrectas no se arreglan esperando: fallar de inmediato
                $mensaje = $exception->getMessage();
                $noReintentar = stripos($mensaje, 'password authentication failed') !== false
                             || stripos($mensaje, 'does not exist') !== false;

                if ($i === $intentos || $noReintentar) {
                    // El detalle técnico solo va a los logs del servidor, nunca al público
                    error_log("Error de conexión a la BD (intento $i): " . $exception->getMessage());
                    http_response_code(503);
                    echo json_encode([
                        "success" => false,
                        "message" => "El servicio se está iniciando. Intenta de nuevo en unos segundos."
                    ]);
                    exit;
                }
                sleep($espera);
            }
        }
    }
}

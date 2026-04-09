<?php
// ─────────────────────────────────────────
// Cambia estos valores en InfinityFree:
//   DB_HOST → el host que te dan en cPanel
//   DB_NAME → nombre de tu base de datos
//   DB_USER → usuario MySQL de cPanel
//   DB_PASS → contraseña MySQL de cPanel
// ─────────────────────────────────────────
define('DB_HOST', 'sql106.infinityfree.com');
define('DB_NAME', 'if0_41614883_db_libreria');
define('DB_USER', 'if0_41614883');
define('DB_PASS', 'Y9vS4I6vM1g');

function getConexion(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            die('<div style="font-family:sans-serif;color:red;padding:2rem">Error de conexión: ' . $e->getMessage() . '</div>');
        }
    }
    return $pdo;
}
?>

<?php
// =============================================
// Configuración de Base de Datos - Railway
// Lee las variables de entorno automáticamente
// =============================================

define('DB_HOST', getenv('MYSQLHOST')     ?: getenv('DB_HOST') ?: 'localhost');
define('DB_USER', getenv('MYSQLUSER')     ?: getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('MYSQLPASSWORD') ?: getenv('DB_PASS') ?: '');
define('DB_NAME', getenv('MYSQLDATABASE') ?: getenv('DB_NAME') ?: 'inventario_db');
define('DB_PORT', getenv('MYSQLPORT')     ?: getenv('DB_PORT') ?: 3306);

function conectar() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, (int)DB_PORT);
    if ($conn->connect_error) {
        die("<p style='color:red;font-family:sans-serif;text-align:center;padding:30px;'>
            ❌ Error de conexión: " . $conn->connect_error . "
            <br><small>Revisa las variables de entorno en Railway.</small>
        </p>");
    }
    $conn->set_charset("utf8mb4");
    return $conn;
}
?>

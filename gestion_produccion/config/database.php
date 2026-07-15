<?php
/**
 * database.php — Conexión PDO a la base de datos MySQL
 * 
 * Configuración de la conexión a la base 'gestion_metalmecanica'.
 * Usa PDO con sentencias preparadas para seguridad contra SQL Injection.
 */

// Datos de conexión (XAMPP por defecto)
define('DB_HOST', 'localhost');
define('DB_NAME', 'gestion_metalmecanica');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

/**
 * Retorna una instancia PDO (singleton).
 * Si la conexión falla, muestra un error amigable y detiene la ejecución.
 *
 * @return PDO Instancia de conexión a la base de datos
 */
function getDB() {
    static $pdo = null;

    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        
        $opciones = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // Lanzar excepciones en errores
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,         // Resultados como arrays asociativos
            PDO::ATTR_EMULATE_PREPARES   => false,                    // Usar sentencias preparadas reales
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $opciones);
        } catch (PDOException $e) {
            // En producción, loggear el error real y mostrar mensaje genérico
            die("Error de conexión a la base de datos. Contacte al administrador.");
        }
    }

    return $pdo;
}

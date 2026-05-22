<?php
$localDatabaseConfigPath = __DIR__ . '/database.local.php';
$localDatabaseConfig = is_file($localDatabaseConfigPath) ? require $localDatabaseConfigPath : [];

define('DB_HOST', $localDatabaseConfig['host'] ?? getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', $localDatabaseConfig['name'] ?? getenv('DB_NAME') ?: 'hasna_farm');
define('DB_USER', $localDatabaseConfig['user'] ?? getenv('DB_USER') ?: 'root');
define('DB_PASS', $localDatabaseConfig['pass'] ?? getenv('DB_PASS') ?: '');
define('DB_CHARSET', $localDatabaseConfig['charset'] ?? getenv('DB_CHARSET') ?: 'utf8mb4');

function get_database_connection(): PDO
{
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

    return new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}

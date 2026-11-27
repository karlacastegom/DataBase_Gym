<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

// Las credenciales viven en /config (fuera de la carpeta pública y bloqueada por .htaccess)
$config = require __DIR__ . '/../config/config.php';
require __DIR__ . '/helpers.php';
require __DIR__ . '/validators.php';

try {
    $dsn = "mysql:host={$config['db_host']};dbname={$config['db_name']};charset={$config['db_charset']}";
    $pdo = new PDO($dsn, $config['db_user'], $config['db_pass'], [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,   // consultas preparadas reales
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    exit('Error de conexión / Connection error. Revisa config/config.php');
}

// Idioma: sesión -> cookie -> español
$lang = $_SESSION['lang'] ?? ($_COOKIE['lang'] ?? 'es');
if (!in_array($lang, ['es', 'en'], true)) { $lang = 'es'; }
$_SESSION['lang'] = $lang;
$T = require __DIR__ . "/lang/$lang.php";

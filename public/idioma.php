<?php
require __DIR__ . '/../app/bootstrap.php';
$l = $_GET['l'] ?? 'es';
if (in_array($l, ['es', 'en'], true)) {
    $_SESSION['lang'] = $l;
    setcookie('lang', $l, ['expires' => time() + 60 * 60 * 24 * 365, 'path' => '/', 'samesite' => 'Lax']);
}
// Solo se permiten redirecciones locales (evita open redirect)
$back = (string)($_GET['back'] ?? 'index.php');
$file = basename(parse_url($back, PHP_URL_PATH) ?: 'index.php');
$query = parse_url($back, PHP_URL_QUERY);
if (!preg_match('/^[a-z_]+\.php$/', $file)) { $file = 'index.php'; }
redirect($file . ($query ? '?' . $query : ''));

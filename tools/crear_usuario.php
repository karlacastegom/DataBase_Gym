<?php
// Crea (o actualiza) un usuario desde la terminal. La contraseña se guarda con password_hash().
// Uso:  php tools/crear_usuario.php <usuario> <contraseña> <admin|operador> "<Nombre completo>"
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('Solo CLI'); }
if ($argc < 5) { fwrite(STDERR, "Uso: php tools/crear_usuario.php <usuario> <contraseña> <admin|operador> \"<Nombre completo>\"\n"); exit(1); }
[, $usuario, $pass, $rol, $nombre] = $argv;
if (!preg_match('/^[A-Za-z0-9_.\-]{3,30}$/', $usuario)) { fwrite(STDERR, "Usuario inválido (3-30: letras, números, . - _)\n"); exit(1); }
if (!in_array($rol, ['admin', 'operador'], true)) { fwrite(STDERR, "El rol debe ser admin u operador\n"); exit(1); }
if (strlen($pass) < 8 || !preg_match('/[A-Za-z]/', $pass) || !preg_match('/\d/', $pass)) { fwrite(STDERR, "Contraseña: mínimo 8 caracteres con letras y números\n"); exit(1); }
$c = require __DIR__ . '/../config/config.php';
$pdo = new PDO("mysql:host={$c['db_host']};dbname={$c['db_name']};charset={$c['db_charset']}", $c['db_user'], $c['db_pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$st = $pdo->prepare('INSERT INTO usuarios (nombre, usuario, password_hash, rol, activo) VALUES (?, ?, ?, ?, 1)
                     ON DUPLICATE KEY UPDATE nombre = VALUES(nombre), password_hash = VALUES(password_hash), rol = VALUES(rol), activo = 1');
$st->execute([$nombre, $usuario, password_hash($pass, PASSWORD_DEFAULT), $rol]);
echo "Usuario '$usuario' ($rol) listo.\n";

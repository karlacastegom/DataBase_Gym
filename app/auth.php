<?php
declare(strict_types=1);

/**
 * Matriz de permisos por rol. Es el ÚNICO lugar donde se define qué puede hacer cada rol.
 * Se valida en el servidor con require_perm() y en la interfaz con can().
 */
const PERMISOS = [
    'admin'    => ['ver', 'crear', 'editar', 'eliminar', 'exportar', 'usuarios'],
    'operador' => ['ver', 'crear', 'editar', 'exportar'],
];
const SESSION_IDLE_SECONDS = 1800;   // 30 min de inactividad

function current_user(): ?array { return $_SESSION['user'] ?? null; }

function can(string $perm): bool {
    $u = current_user();
    return $u !== null && in_array($perm, PERMISOS[$u['rol']] ?? [], true);
}

function end_session(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

/** Protege páginas privadas: sesión válida, sin expirar y usuario aún activo en la BD */
function require_login(): void {
    global $pdo;
    $u = current_user();
    if (!$u) { redirect('login.php'); }
    if (time() - ($_SESSION['last'] ?? time()) > SESSION_IDLE_SECONDS) {
        end_session();
        session_start();
        flash('warning', t('warn_session_expired'));
        redirect('login.php');
    }
    $st = $pdo->prepare('SELECT id_usuario, nombre, usuario, rol, activo FROM usuarios WHERE id_usuario = ?');
    $st->execute([$u['id']]);
    $row = $st->fetch();
    if (!$row || !(int)$row['activo']) {
        end_session();
        session_start();
        redirect('login.php');
    }
    // Rol y nombre siempre frescos desde la BD (si el admin cambia un rol, aplica de inmediato)
    $_SESSION['user'] = ['id' => (int)$row['id_usuario'], 'nombre' => $row['nombre'], 'usuario' => $row['usuario'], 'rol' => $row['rol']];
    $_SESSION['last'] = time();
}

/** Exige un permiso en el servidor; si no lo tiene, redirige con mensaje */
function require_perm(string $perm): void {
    require_login();
    if (!can($perm)) {
        flash('danger', t('err_forbidden'));
        redirect('index.php');
    }
}

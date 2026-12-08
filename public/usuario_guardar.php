<?php
require __DIR__ . '/../app/bootstrap.php';
only_post();
csrf_check();
require_perm('usuarios');
$id = ctype_digit((string)($_POST['id_usuario'] ?? '')) ? (int)$_POST['id_usuario'] : 0;
[$d, $err] = validate_usuario($_POST, $id);
$back = 'usuario_form.php' . ($id ? '?id=' . $id : '');
$keep = ['nombre' => $d['nombre'], 'usuario' => $d['usuario'], 'rol' => $d['rol'], 'activo' => $d['activo']];   // nunca se devuelve la contraseña al formulario
if ($err) {
    $_SESSION['old'] = $keep; $_SESSION['errors'] = $err;
    flash('warning', t('warn_validation'));
    redirect($back);
}
// Regla: siempre debe quedar al menos un administrador activo
if ($id && !($d['rol'] === 'admin' && $d['activo'])) {
    $c = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE rol='admin' AND activo=1 AND id_usuario <> ?");
    $c->execute([$id]);
    if ((int)$c->fetchColumn() === 0) {
        $_SESSION['old'] = $keep;
        flash('danger', t('err_last_admin'));
        redirect($back);
    }
}
try {
    if ($id) {
        if ($d['password'] !== '') {
            $st = $pdo->prepare('UPDATE usuarios SET nombre=?, usuario=?, rol=?, activo=?, password_hash=? WHERE id_usuario=?');
            $st->execute([$d['nombre'], $d['usuario'], $d['rol'], $d['activo'], password_hash($d['password'], PASSWORD_DEFAULT), $id]);
        } else {
            $st = $pdo->prepare('UPDATE usuarios SET nombre=?, usuario=?, rol=?, activo=? WHERE id_usuario=?');
            $st->execute([$d['nombre'], $d['usuario'], $d['rol'], $d['activo'], $id]);
        }
        flash('success', t('ok_updated'));
    } else {
        $st = $pdo->prepare('INSERT INTO usuarios (nombre, usuario, password_hash, rol, activo) VALUES (?, ?, ?, ?, ?)');
        $st->execute([$d['nombre'], $d['usuario'], password_hash($d['password'], PASSWORD_DEFAULT), $d['rol'], $d['activo']]);
        flash('success', t('ok_created'));
    }
} catch (PDOException $e) {
    $_SESSION['old'] = $keep;
    if (($e->errorInfo[1] ?? 0) === 1062) { $_SESSION['errors'] = ['usuario' => 'v_user']; flash('danger', t('err_duplicate_user')); }
    else { error_log($e->getMessage()); flash('danger', t('err_generic')); }
    redirect($back);
}
redirect('usuarios.php');

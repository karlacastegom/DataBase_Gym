<?php
require __DIR__ . '/../app/bootstrap.php';
only_post();
csrf_check();
require_perm('usuarios');
$id = ctype_digit((string)($_POST['id_usuario'] ?? '')) ? (int)$_POST['id_usuario'] : 0;
if ($id === current_user()['id']) { flash('danger', t('err_self_delete')); redirect('usuarios.php'); }
$c = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE rol='admin' AND activo=1 AND id_usuario <> ?");
$c->execute([$id]);
if ((int)$c->fetchColumn() === 0) { flash('danger', t('err_last_admin')); redirect('usuarios.php'); }
try {
    $st = $pdo->prepare('DELETE FROM usuarios WHERE id_usuario = ?');
    $st->execute([$id]);
    flash($st->rowCount() ? 'success' : 'danger', $st->rowCount() ? t('ok_deleted') : t('err_not_found'));
} catch (PDOException $e) {
    error_log($e->getMessage());
    flash('danger', t('err_generic'));
}
redirect('usuarios.php');

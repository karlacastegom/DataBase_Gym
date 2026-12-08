<?php
require __DIR__ . '/../app/bootstrap.php';
only_post();
csrf_check();
require_perm('eliminar');
$id = ctype_digit((string)($_POST['id_socio'] ?? '')) ? (int)$_POST['id_socio'] : 0;
try {
    $c = $pdo->prepare('SELECT COUNT(*) FROM evaluaciones_fisicas WHERE id_socio = ?');
    $c->execute([$id]);
    $n = (int)$c->fetchColumn();
    $st = $pdo->prepare('DELETE FROM socios WHERE id_socio = ?');
    $st->execute([$id]);
    if ($st->rowCount() === 0) {
        flash('danger', t('err_not_found'));
    } elseif ($n > 0) {
        flash('warning', t('warn_deleted_cascade', $n));   // ON DELETE CASCADE sobre la entidad débil
    } else {
        flash('success', t('ok_deleted'));
    }
} catch (PDOException $e) {
    flash('danger', t('err_generic'));
}
redirect('socios.php');

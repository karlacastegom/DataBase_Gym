<?php
require __DIR__ . '/../app/bootstrap.php';
only_post();
csrf_check();
require_perm('eliminar');
$s = ctype_digit((string)($_POST['id_socio'] ?? '')) ? (int)$_POST['id_socio'] : 0;
$n = ctype_digit((string)($_POST['num_evaluacion'] ?? '')) ? (int)$_POST['num_evaluacion'] : 0;
try {
    $st = $pdo->prepare('DELETE FROM evaluaciones_fisicas WHERE id_socio = ? AND num_evaluacion = ?');
    $st->execute([$s, $n]);
    flash($st->rowCount() ? 'success' : 'danger', $st->rowCount() ? t('ok_deleted') : t('err_not_found'));
} catch (PDOException $e) {
    flash('danger', t('err_generic'));
}
redirect('evaluaciones.php');

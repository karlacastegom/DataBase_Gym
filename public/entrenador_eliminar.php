<?php
require __DIR__ . '/../app/bootstrap.php';
only_post();
csrf_check();
require_perm('eliminar');
$id = ctype_digit((string)($_POST['id_entrenador'] ?? '')) ? (int)$_POST['id_entrenador'] : 0;
try {
    $c = $pdo->prepare('SELECT COUNT(*) FROM socios WHERE id_entrenador = ?');
    $c->execute([$id]);
    $n = (int)$c->fetchColumn();
    $st = $pdo->prepare('DELETE FROM entrenadores WHERE id_entrenador = ?');   // FK: ON DELETE SET NULL en socios
    $st->execute([$id]);
    if ($st->rowCount() === 0)  { flash('danger', t('err_not_found')); }
    elseif ($n > 0)             { flash('warning', t('warn_trainer_deleted', $n)); }
    else                        { flash('success', t('ok_deleted')); }
} catch (PDOException $e) {
    error_log($e->getMessage());
    flash('danger', t('err_generic'));
}
redirect('entrenadores.php');

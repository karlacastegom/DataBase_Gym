<?php
require __DIR__ . '/../app/bootstrap.php';
only_post();
csrf_check();
$id = ctype_digit((string)($_POST['id_entrenador'] ?? '')) ? (int)$_POST['id_entrenador'] : 0;
require_perm($id ? 'editar' : 'crear');
[$d, $err] = validate_entrenador($_POST);
$back = 'entrenador_form.php' . ($id ? '?id=' . $id : '');
if ($err) {
    $_SESSION['old'] = $d; $_SESSION['errors'] = $err;
    flash('warning', t('warn_validation'));
    redirect($back);
}
$tel = $d['telefono'] !== '' ? $d['telefono'] : null;
try {
    if ($id) {
        $st = $pdo->prepare('UPDATE entrenadores SET nombre=?, apellidos=?, especialidad=?, telefono=? WHERE id_entrenador=?');
        $st->execute([$d['nombre'], $d['apellidos'], $d['especialidad'], $tel, $id]);
        flash('success', t('ok_updated'));
    } else {
        $st = $pdo->prepare('INSERT INTO entrenadores (nombre, apellidos, especialidad, telefono) VALUES (?, ?, ?, ?)');
        $st->execute([$d['nombre'], $d['apellidos'], $d['especialidad'], $tel]);
        flash('success', t('ok_created'));
    }
} catch (PDOException $e) {
    error_log($e->getMessage());
    $_SESSION['old'] = $d;
    flash('danger', t('err_generic'));
    redirect($back);
}
redirect('entrenadores.php');

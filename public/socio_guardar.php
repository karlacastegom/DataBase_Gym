<?php
require __DIR__ . '/../app/bootstrap.php';
only_post();
csrf_check();

$id = ctype_digit((string)($_POST['id_socio'] ?? '')) ? (int)$_POST['id_socio'] : 0;
require_perm($id ? 'editar' : 'crear');
[$d, $err] = validate_socio($_POST, $pdo);
$back = 'socio_form.php' . ($id ? '?id=' . $id : '');

if ($err) {
    $_SESSION['old'] = $d; $_SESSION['errors'] = $err;
    flash('warning', t('warn_validation'));
    redirect($back);
}

$params = [
    ':nombre' => $d['nombre'], ':ap' => $d['apellido_paterno'],
    ':am' => $d['apellido_materno'] !== '' ? $d['apellido_materno'] : null,
    ':fn' => $d['fecha_nacimiento'], ':gen' => $d['genero'], ':tel' => $d['telefono'], ':email' => $d['email'],
    ':dir' => $d['direccion'] !== '' ? $d['direccion'] : null,
    ':fi' => $d['fecha_inscripcion'], ':est' => $d['estatus'], ':plan' => (int)$d['id_plan'],
    ':ent' => $d['id_entrenador'] !== '' ? (int)$d['id_entrenador'] : null,
];
try {
    if ($id) {
        $st = $pdo->prepare('UPDATE socios SET nombre=:nombre, apellido_paterno=:ap, apellido_materno=:am, fecha_nacimiento=:fn,
            genero=:gen, telefono=:tel, email=:email, direccion=:dir, fecha_inscripcion=:fi, estatus=:est, id_plan=:plan,
            id_entrenador=:ent WHERE id_socio=:id');
        $st->execute($params + [':id' => $id]);
        flash('success', t('ok_updated'));
    } else {
        $st = $pdo->prepare('INSERT INTO socios (nombre, apellido_paterno, apellido_materno, fecha_nacimiento, genero, telefono,
            email, direccion, fecha_inscripcion, estatus, id_plan, id_entrenador)
            VALUES (:nombre, :ap, :am, :fn, :gen, :tel, :email, :dir, :fi, :est, :plan, :ent)');
        $st->execute($params);
        flash('success', t('ok_created'));
    }
} catch (PDOException $ex) {
    $_SESSION['old'] = $d;
    if (($ex->errorInfo[1] ?? 0) === 1062) {
        $_SESSION['errors'] = ['email' => 'v_email'];
        flash('danger', t('err_duplicate_email'));
    } else {
        flash('danger', t('err_generic'));
    }
    redirect($back);
}
redirect('socios.php');

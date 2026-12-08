<?php
require __DIR__ . '/../app/bootstrap.php';
only_post();
csrf_check();

$idSocio = ctype_digit((string)($_POST['id_socio'] ?? '')) ? (int)$_POST['id_socio'] : 0;
$num     = ctype_digit((string)($_POST['num_evaluacion'] ?? '')) ? (int)$_POST['num_evaluacion'] : 0;
$editing = $idSocio && $num;
require_perm($editing ? 'editar' : 'crear');
[$d, $err] = validate_eval($_POST, $pdo);
$back = 'evaluacion_form.php' . ($editing ? "?id_socio=$idSocio&num=$num" : '');

if ($err) {
    $_SESSION['old'] = $d; $_SESSION['errors'] = $err;
    flash('warning', t('warn_validation'));
    redirect($back);
}
$vals = [
    ':fecha' => $d['fecha'], ':peso' => $d['peso_kg'], ':est' => (int)$d['estatura_cm'],
    ':grasa' => $d['porcentaje_grasa'] !== '' ? $d['porcentaje_grasa'] : null,
    ':pa'    => $d['presion_arterial'] !== '' ? $d['presion_arterial'] : null,
    ':obj'   => $d['objetivo'],
    ':obs'   => $d['observaciones'] !== '' ? $d['observaciones'] : null,
];
try {
    if ($editing) {
        $st = $pdo->prepare('UPDATE evaluaciones_fisicas SET fecha=:fecha, peso_kg=:peso, estatura_cm=:est, porcentaje_grasa=:grasa,
            presion_arterial=:pa, objetivo=:obj, observaciones=:obs WHERE id_socio=:s AND num_evaluacion=:n');
        $st->execute($vals + [':s' => $idSocio, ':n' => $num]);
        flash('success', t('ok_updated'));
    } else {
        // Entidad débil: num_evaluacion se calcula por socio (MAX+1) dentro de una transacción
        $pdo->beginTransaction();
        $s = (int)$d['id_socio'];
        $q = $pdo->prepare('SELECT COALESCE(MAX(num_evaluacion), 0) + 1 FROM evaluaciones_fisicas WHERE id_socio = ? FOR UPDATE');
        $q->execute([$s]);
        $next = (int)$q->fetchColumn();
        $st = $pdo->prepare('INSERT INTO evaluaciones_fisicas (id_socio, num_evaluacion, fecha, peso_kg, estatura_cm, porcentaje_grasa,
            presion_arterial, objetivo, observaciones) VALUES (:s, :n, :fecha, :peso, :est, :grasa, :pa, :obj, :obs)');
        $st->execute($vals + [':s' => $s, ':n' => $next]);
        $pdo->commit();
        flash('success', t('ok_created'));
    }
} catch (PDOException $ex) {
    if ($pdo->inTransaction()) { $pdo->rollBack(); }
    $_SESSION['old'] = $d;
    flash('danger', t('err_generic'));
    redirect($back);
}
redirect('evaluaciones.php');

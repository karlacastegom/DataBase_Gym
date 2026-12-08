<?php
require __DIR__ . '/../app/bootstrap.php';
require_perm('ver');
$id = ctype_digit((string)($_GET['id'] ?? '')) ? (int)$_GET['id'] : 0;

$st = $pdo->prepare("SELECT s.*, p.nombre AS plan, p.precio_mensual, CONCAT(e.nombre,' ',e.apellidos) AS entrenador,
                            e.especialidad, TIMESTAMPDIFF(YEAR, s.fecha_nacimiento, CURDATE()) AS edad
                     FROM socios s INNER JOIN planes p ON p.id_plan = s.id_plan
                     LEFT JOIN entrenadores e ON e.id_entrenador = s.id_entrenador WHERE s.id_socio = ?");
$st->execute([$id]);
$s = $st->fetch();
if (!$s) { flash('danger', t('err_not_found')); redirect('socios.php'); }

$ev = $pdo->prepare('SELECT * FROM evaluaciones_fisicas WHERE id_socio = ? ORDER BY num_evaluacion');
$ev->execute([$id]);
$evals = $ev->fetchAll();
// COUNT / MIN / MAX / AVG sobre las evaluaciones del socio
$ag = $pdo->prepare('SELECT COUNT(*) n, MIN(peso_kg) mn, MAX(peso_kg) mx, AVG(peso_kg) av FROM evaluaciones_fisicas WHERE id_socio = ?');
$ag->execute([$id]);
$agg = $ag->fetch();

$badge = ['activo' => 'success', 'inactivo' => 'secondary', 'suspendido' => 'warning'];
$full = trim($s['nombre'] . ' ' . $s['apellido_paterno'] . ' ' . $s['apellido_materno']);
$rows = [
    ['f_fecha_nacimiento', $s['fecha_nacimiento'] . ' (' . $s['edad'] . ' ' . t('years') . ')'], ['f_genero', t('g_' . $s['genero'])],
    ['f_telefono', $s['telefono']], ['f_email', $s['email']], ['f_direccion', $s['direccion'] ?? '—'],
    ['f_fecha_inscripcion', $s['fecha_inscripcion']], ['f_plan', $s['plan'] . ' ($' . number_format((float)$s['precio_mensual'], 2) . ')'],
    ['f_entrenador', $s['entrenador'] ? $s['entrenador'] . ' · ' . $s['especialidad'] : '—'],
];
$pageTitle = $full; $active = 'socios';
include __DIR__ . '/../app/views/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h1 class="h3 page-title mb-0"><?= e(t('member_detail')) ?> · #<?= (int)$s['id_socio'] ?></h1>
  <div class="d-flex gap-2">
    <?php if (can('crear')): ?><a class="btn btn-outline-success" href="evaluacion_form.php?id_socio=<?= $id ?>"><i class="bi bi-clipboard2-plus-fill"></i> <?= e(t('btn_add_eval')) ?></a><?php endif; ?>
    <?php if (can('editar')): ?><a class="btn btn-outline-primary" href="socio_form.php?id=<?= $id ?>"><i class="bi bi-pencil-fill"></i> <?= e(t('btn_edit')) ?></a><?php endif; ?>
    <a class="btn btn-outline-secondary" href="socios.php"><i class="bi bi-arrow-left"></i> <?= e(t('btn_back')) ?></a>
  </div>
</div>
<div class="row g-3">
  <div class="col-lg-6"><div class="card h-100"><div class="card-body">
    <h2 class="h4"><?= e($full) ?> <span class="badge text-bg-<?= $badge[$s['estatus']] ?> fs-6"><?= e(t('s_' . $s['estatus'])) ?></span></h2>
    <dl class="row mb-0 mt-3">
      <?php foreach ($rows as [$k, $v]): ?><dt class="col-sm-5 detail-label"><?= e(t($k)) ?></dt><dd class="col-sm-7"><?= e($v) ?></dd><?php endforeach; ?>
    </dl></div></div></div>
  <div class="col-lg-6"><div class="card h-100"><div class="card-body">
    <h2 class="h5"><i class="bi bi-graph-up text-accent"></i> <?= e(t('eval_summary')) ?></h2>
    <?php if ((int)$agg['n'] === 0): ?><p class="text-body-secondary mb-0"><?= e(t('no_evals')) ?></p>
    <?php else: ?><div class="row text-center g-2 mt-1">
      <?php foreach ([['stat_count', (int)$agg['n']], ['stat_min', $agg['mn'] . ' kg'], ['stat_max', $agg['mx'] . ' kg'], ['stat_avg', number_format((float)$agg['av'], 1) . ' kg']] as [$k, $v]): ?>
        <div class="col-6"><div class="p-2 border rounded"><div class="detail-label"><?= e(t($k)) ?></div><div class="fs-4 fw-bold"><?= e($v) ?></div></div></div>
      <?php endforeach; ?></div><?php endif; ?>
  </div></div></div>
</div>
<?php if ($evals): ?>
<div class="card mt-3"><div class="card-header fw-semibold"><i class="bi bi-clipboard2-pulse-fill text-accent"></i> <?= e(t('evals_title')) ?></div>
<div class="table-responsive"><table class="table table-striped mb-0">
  <thead><tr><th>#</th><th><?= e(t('f_fecha')) ?></th><th><?= e(t('f_peso')) ?></th><th><?= e(t('f_estatura')) ?></th><th><?= e(t('f_grasa')) ?></th><th><?= e(t('f_presion')) ?></th><th><?= e(t('f_objetivo')) ?></th><th><?= e(t('f_observaciones')) ?></th></tr></thead>
  <tbody><?php foreach ($evals as $r): ?>
    <tr><td><?= (int)$r['num_evaluacion'] ?></td><td><?= e($r['fecha']) ?></td><td><?= e($r['peso_kg']) ?></td><td><?= (int)$r['estatura_cm'] ?></td>
    <td><?= e($r['porcentaje_grasa'] ?? '—') ?></td><td><?= e($r['presion_arterial'] ?? '—') ?></td><td><?= e(t('o_' . $r['objetivo'])) ?></td><td><?= e($r['observaciones'] ?? '—') ?></td></tr>
  <?php endforeach; ?></tbody></table></div></div>
<?php endif; ?>
<?php include __DIR__ . '/../app/views/footer.php'; ?>

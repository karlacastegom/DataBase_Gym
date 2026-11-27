<?php
require __DIR__ . '/../app/bootstrap.php';
$stats = [
    ['stat_members',  'people-fill',          (int)$pdo->query('SELECT COUNT(*) FROM socios')->fetchColumn()],
    ['stat_active',   'check-circle-fill',    (int)$pdo->query("SELECT COUNT(*) FROM socios WHERE estatus='activo'")->fetchColumn()],
    ['stat_evals',    'clipboard2-pulse-fill',(int)$pdo->query('SELECT COUNT(*) FROM evaluaciones_fisicas')->fetchColumn()],
    ['stat_trainers', 'award-fill',           (int)$pdo->query('SELECT COUNT(*) FROM entrenadores')->fetchColumn()],
];
$latest = $pdo->query("SELECT CONCAT(s.nombre,' ',s.apellido_paterno) AS socio, ev.num_evaluacion, ev.fecha, ev.peso_kg, ev.objetivo
                       FROM evaluaciones_fisicas ev JOIN socios s ON s.id_socio = ev.id_socio
                       ORDER BY ev.fecha DESC LIMIT 5")->fetchAll();
$pageTitle = t('home_title'); $active = 'home';
include __DIR__ . '/../app/views/header.php';
?>
<h1 class="h3 page-title mb-1"><?= e(t('home_title')) ?></h1>
<p class="text-body-secondary mb-4"><?= e(t('home_sub')) ?></p>
<div class="row g-3 mb-4">
  <?php foreach ($stats as [$label, $icon, $n]): ?>
  <div class="col-6 col-lg-3"><div class="card stat-card h-100"><div class="card-body d-flex justify-content-between align-items-center">
    <div><div class="text-body-secondary small"><?= e(t($label)) ?></div><div class="display-6"><?= $n ?></div></div>
    <i class="bi bi-<?= $icon ?> fs-1 text-accent"></i></div></div></div>
  <?php endforeach; ?>
</div>
<div class="d-flex flex-wrap gap-2 mb-4">
  <a class="btn btn-accent" href="socios.php"><i class="bi bi-people-fill"></i> <?= e(t('go_members')) ?></a>
  <a class="btn btn-outline-secondary" href="evaluaciones.php"><i class="bi bi-clipboard2-pulse-fill"></i> <?= e(t('go_evals')) ?></a>
  <a class="btn btn-outline-secondary" href="reporte.php"><i class="bi bi-table"></i> <?= e(t('go_report')) ?></a>
</div>
<div class="card"><div class="card-header fw-semibold"><i class="bi bi-clock-history"></i> <?= e(t('latest_evals')) ?></div>
<div class="table-responsive"><table class="table table-hover mb-0">
  <thead><tr><th><?= e(t('f_socio')) ?></th><th>#</th><th><?= e(t('f_fecha')) ?></th><th><?= e(t('f_peso')) ?></th><th><?= e(t('f_objetivo')) ?></th></tr></thead>
  <tbody>
  <?php foreach ($latest as $r): ?>
    <tr><td><?= e($r['socio']) ?></td><td><?= (int)$r['num_evaluacion'] ?></td><td><?= e($r['fecha']) ?></td><td><?= e($r['peso_kg']) ?></td><td><?= e(t('o_' . $r['objetivo'])) ?></td></tr>
  <?php endforeach; ?>
  </tbody></table></div></div>
<?php include __DIR__ . '/../app/views/footer.php'; ?>

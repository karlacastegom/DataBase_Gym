<?php
require __DIR__ . '/../app/bootstrap.php';
$per = 10;
$sqlFrom = "FROM socios s
JOIN planes p ON p.id_plan = s.id_plan
LEFT JOIN entrenadores e ON e.id_entrenador = s.id_entrenador
JOIN evaluaciones_fisicas ev ON ev.id_socio = s.id_socio";
$total = (int)$pdo->query("SELECT COUNT(*) $sqlFrom")->fetchColumn();
$pages = max(1, (int)ceil($total / $per));
$page  = min(max(1, (int)($_GET['page'] ?? 1)), $pages);

$selectSql = "SELECT s.id_socio, CONCAT(s.nombre,' ',s.apellido_paterno) AS socio,
       p.nombre AS plan, CONCAT(e.nombre,' ',e.apellidos) AS entrenador,
       ev.num_evaluacion, ev.fecha, ev.peso_kg, ev.objetivo
$sqlFrom
ORDER BY ev.fecha DESC";
$st = $pdo->prepare($selectSql . ' LIMIT :lim OFFSET :off');
$st->bindValue(':lim', $per, PDO::PARAM_INT);
$st->bindValue(':off', ($page - 1) * $per, PDO::PARAM_INT);
$st->execute();
$rows = $st->fetchAll();

$sumSql = "SELECT p.nombre AS plan, p.precio_mensual, COUNT(s.id_socio) AS socios
FROM planes p
LEFT JOIN socios s ON s.id_plan = p.id_plan
GROUP BY p.id_plan, p.nombre, p.precio_mensual
ORDER BY socios DESC";
$summary = $pdo->query($sumSql)->fetchAll();

$pageTitle = t('report_title'); $active = 'reporte';
include __DIR__ . '/../app/views/header.php';
?>
<h1 class="h3 page-title mb-1"><?= e(t('report_title')) ?></h1>
<p class="text-body-secondary mb-3"><?= e(t('report_sub')) ?></p>

<div class="card mb-4"><div class="table-responsive"><table class="table table-striped table-hover mb-0">
  <thead><tr><th><?= e(t('f_id')) ?></th><th><?= e(t('f_socio')) ?></th><th><?= e(t('f_plan')) ?></th><th class="d-none d-md-table-cell"><?= e(t('f_entrenador')) ?></th>
  <th>#</th><th><?= e(t('f_fecha')) ?></th><th><?= e(t('f_peso')) ?></th><th><?= e(t('f_objetivo')) ?></th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr><td><?= (int)$r['id_socio'] ?></td><td><?= e($r['socio']) ?></td><td><?= e($r['plan']) ?></td>
    <td class="d-none d-md-table-cell"><?= e($r['entrenador'] ?? '—') ?></td><td><?= (int)$r['num_evaluacion'] ?></td>
    <td><?= e($r['fecha']) ?></td><td><?= e($r['peso_kg']) ?></td><td><?= e(t('o_' . $r['objetivo'])) ?></td></tr>
  <?php endforeach; ?>
  </tbody></table></div></div>
<?= pagination($total, $page, $per) ?>

<h2 class="h5 mt-4"><i class="bi bi-bar-chart-fill text-accent"></i> <?= e(t('report_summary')) ?></h2>
<div class="card mb-4"><div class="table-responsive"><table class="table mb-0">
  <thead><tr><th><?= e(t('f_plan')) ?></th><th><?= e(t('f_precio')) ?></th><th><?= e(t('f_miembros')) ?></th></tr></thead>
  <tbody><?php foreach ($summary as $r): ?>
    <tr><td><?= e($r['plan']) ?></td><td>$<?= number_format((float)$r['precio_mensual'], 2) ?></td><td><?= (int)$r['socios'] ?></td></tr>
  <?php endforeach; ?></tbody></table></div></div>

<h2 class="h5"><i class="bi bi-code-slash text-accent"></i> <?= e(t('report_query')) ?></h2>
<pre class="sql"><?= e($selectSql) ?></pre>
<?php include __DIR__ . '/../app/views/footer.php'; ?>

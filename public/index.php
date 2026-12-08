<?php
require __DIR__ . '/../app/bootstrap.php';
require_login();

$planes = $pdo->query('SELECT id_plan, nombre FROM planes ORDER BY id_plan')->fetchAll(PDO::FETCH_KEY_PAIR);
// Cinco registros más recientes (INNER JOIN + ORDER BY + LIMIT)
$recent = $pdo->query("SELECT s.id_socio, CONCAT(s.nombre,' ',s.apellido_paterno) AS socio, p.nombre AS plan, s.fecha_inscripcion, s.estatus
                       FROM socios s INNER JOIN planes p ON p.id_plan = s.id_plan
                       ORDER BY s.fecha_inscripcion DESC, s.id_socio DESC LIMIT 5")->fetchAll();
$badge = ['activo' => 'success', 'inactivo' => 'secondary', 'suspendido' => 'warning'];
$kpis = [['kpiSocios', 'kpi_socios', 'people-fill'], ['kpiActivos', 'kpi_activos', 'check-circle-fill'],
         ['kpiIngresos', 'kpi_ingresos', 'cash-coin'], ['kpiPeso', 'kpi_peso', 'speedometer2']];
$quick = [['socios.php', 'people-fill', 'nav_members'], ['evaluaciones.php', 'clipboard2-pulse-fill', 'nav_evals'],
          ['entrenadores.php', 'award-fill', 'nav_trainers'], ['reporte.php', 'table', 'nav_report']];
$pageTitle = t('dash_title'); $active = 'home';
$extraScripts = ['https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js', 'assets/js/dashboard.js'];
include __DIR__ . '/../app/views/header.php';
?>
<h1 class="h3 page-title mb-1"><?= e(t('dash_title')) ?></h1>
<p class="text-body-secondary mb-3"><?= e(t('dash_sub')) ?></p>

<form id="dashFilters" class="card card-body mb-3">
  <div class="row g-2 align-items-end">
    <div class="col-12 col-md-3"><label class="form-label small"><?= e(t('date_from')) ?></label><input type="date" class="form-control" name="desde"></div>
    <div class="col-12 col-md-3"><label class="form-label small"><?= e(t('date_to')) ?></label><input type="date" class="form-control" name="hasta"></div>
    <div class="col-12 col-md-3"><label class="form-label small"><?= e(t('f_plan')) ?></label>
      <select class="form-select" name="plan"><option value=""><?= e(t('all')) ?></option>
      <?php foreach ($planes as $id => $n): ?><option value="<?= $id ?>"><?= e($n) ?></option><?php endforeach; ?></select></div>
    <div class="col-12 col-md-3"><button type="button" id="dashClear" class="btn btn-outline-secondary w-100"><i class="bi bi-x-circle"></i> <?= e(t('clear')) ?></button></div>
  </div>
</form>
<div id="dashError" class="alert alert-danger d-none"><?= e(t('err_dashboard')) ?></div>

<div class="row g-3 mb-3">
  <?php foreach ($kpis as [$id, $label, $icon]): ?>
  <div class="col-6 col-xl-3"><div class="card stat-card h-100"><div class="card-body d-flex justify-content-between align-items-center">
    <div><div class="text-body-secondary small"><?= e(t($label)) ?></div><div class="display-6" id="<?= $id ?>">…</div></div>
    <i class="bi bi-<?= $icon ?> fs-1 text-accent"></i></div></div></div>
  <?php endforeach; ?>
</div>

<div class="row g-3 mb-3">
  <div class="col-lg-7"><div class="card h-100"><div class="card-header fw-semibold"><i class="bi bi-bar-chart-fill text-accent"></i> <?= e(t('chart_plan')) ?></div>
    <div class="card-body"><div class="chart-box"><canvas id="chartBar"></canvas></div></div></div></div>
  <div class="col-lg-5"><div class="card h-100"><div class="card-header fw-semibold"><i class="bi bi-pie-chart-fill text-accent"></i> <?= e(t('chart_status')) ?></div>
    <div class="card-body"><div class="chart-box"><canvas id="chartDoughnut"></canvas></div></div></div></div>
</div>

<div class="card mb-3"><div class="card-header fw-semibold"><i class="bi bi-clock-history text-accent"></i> <?= e(t('recent_members')) ?></div>
<div class="table-responsive"><table class="table table-hover mb-0">
  <thead><tr><th>ID</th><th><?= e(t('f_socio')) ?></th><th><?= e(t('f_plan')) ?></th><th><?= e(t('f_fecha_inscripcion')) ?></th><th><?= e(t('f_estatus')) ?></th><th></th></tr></thead>
  <tbody><?php foreach ($recent as $r): ?>
    <tr><td><?= (int)$r['id_socio'] ?></td><td><?= e($r['socio']) ?></td><td><?= e($r['plan']) ?></td><td><?= e($r['fecha_inscripcion']) ?></td>
    <td><span class="badge text-bg-<?= $badge[$r['estatus']] ?>"><?= e(t('s_' . $r['estatus'])) ?></span></td>
    <td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="socio_ver.php?id=<?= (int)$r['id_socio'] ?>"><i class="bi bi-eye-fill"></i></a></td></tr>
  <?php endforeach; ?></tbody></table></div></div>

<h2 class="h5"><?= e(t('quick_access')) ?></h2>
<div class="row g-3">
  <?php foreach ($quick as [$href, $icon, $label]): ?>
  <div class="col-6 col-lg-3"><a href="<?= $href ?>" class="card quick-card h-100"><div class="card-body text-center"><i class="bi bi-<?= $icon ?>"></i><div class="fw-semibold mt-1"><?= e(t($label)) ?></div></div></a></div>
  <?php endforeach; ?>
</div>
<?php include __DIR__ . '/../app/views/footer.php'; ?>

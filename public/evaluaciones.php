<?php
require __DIR__ . '/../app/bootstrap.php';
require_perm('ver');
$per = 10;
$q     = trim((string)($_GET['q'] ?? ''));
$obj   = in_array($_GET['objetivo'] ?? '', OBJETIVOS, true) ? $_GET['objetivo'] : '';
$desde = valid_date((string)($_GET['desde'] ?? '')) ? $_GET['desde'] : '';
$hasta = valid_date((string)($_GET['hasta'] ?? '')) ? $_GET['hasta'] : '';
$soc   = ctype_digit((string)($_GET['id_socio'] ?? '')) ? (int)$_GET['id_socio'] : 0;

$where = []; $p = [];
if ($q !== '') {
    $where[] = '(s.nombre LIKE :q1 OR s.apellido_paterno LIKE :q2 OR s.apellido_materno LIKE :q3)';
    foreach (['q1','q2','q3'] as $k) { $p[":$k"] = "%$q%"; }
}
if ($obj)   { $where[] = 'ev.objetivo = :obj'; $p[':obj'] = $obj; }
if ($desde) { $where[] = 'ev.fecha >= :d1';    $p[':d1'] = $desde; }
if ($hasta) { $where[] = 'ev.fecha <= :d2';    $p[':d2'] = $hasta; }
if ($soc)   { $where[] = 'ev.id_socio = :soc'; $p[':soc'] = $soc; }
$w = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$st = $pdo->prepare("SELECT COUNT(*) FROM evaluaciones_fisicas ev JOIN socios s ON s.id_socio = ev.id_socio $w");
$st->execute($p);
$total = (int)$st->fetchColumn();
$pages = max(1, (int)ceil($total / $per));
$page  = min(max(1, (int)($_GET['page'] ?? 1)), $pages);

$st = $pdo->prepare("SELECT ev.*, CONCAT(s.nombre,' ',s.apellido_paterno) AS socio,
                            ROUND(ev.peso_kg / POW(ev.estatura_cm/100, 2), 1) AS imc
                     FROM evaluaciones_fisicas ev JOIN socios s ON s.id_socio = ev.id_socio
                     $w ORDER BY ev.fecha DESC, ev.id_socio, ev.num_evaluacion DESC LIMIT :lim OFFSET :off");
foreach ($p as $k => $v) { $st->bindValue($k, $v); }
$st->bindValue(':lim', $per, PDO::PARAM_INT);
$st->bindValue(':off', ($page - 1) * $per, PDO::PARAM_INT);
$st->execute();
$rows = $st->fetchAll();

$pageTitle = t('evals_title'); $active = 'evals';
include __DIR__ . '/../app/views/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h1 class="h3 page-title mb-0"><?= e(t('evals_title')) ?></h1>
  <?php if (can('crear')): ?><a href="evaluacion_form.php" class="btn btn-accent"><i class="bi bi-clipboard2-plus-fill"></i> <?= e(t('new_eval')) ?></a><?php endif; ?>
</div>

<form class="card card-body mb-3" method="get">
  <?php if ($soc): ?><input type="hidden" name="id_socio" value="<?= $soc ?>"><?php endif; ?>
  <div class="row g-2">
    <div class="col-12 col-lg-4"><label class="form-label small"><?= e(t('search')) ?></label>
      <input class="form-control" name="q" value="<?= e($q) ?>" placeholder="<?= e(t('search_eval_ph')) ?>"></div>
    <div class="col-12 col-lg-3"><label class="form-label small"><?= e(t('f_objetivo')) ?></label>
      <select class="form-select" name="objetivo"><option value=""><?= e(t('all')) ?></option>
      <?php foreach (OBJETIVOS as $v): ?><option value="<?= $v ?>" <?= $obj === $v ? 'selected' : '' ?>><?= e(t('o_' . $v)) ?></option><?php endforeach; ?></select></div>
    <div class="col-6 col-lg-2"><label class="form-label small"><?= e(t('eval_from')) ?></label><input type="date" class="form-control" name="desde" value="<?= e($desde) ?>"></div>
    <div class="col-6 col-lg-3"><label class="form-label small"><?= e(t('eval_to')) ?></label><input type="date" class="form-control" name="hasta" value="<?= e($hasta) ?>"></div>
    <div class="col-12 d-flex gap-2">
      <button class="btn btn-accent"><i class="bi bi-funnel-fill"></i> <?= e(t('apply')) ?></button>
      <a class="btn btn-outline-secondary" href="evaluaciones.php"><i class="bi bi-x-circle"></i> <?= e(t('clear')) ?></a></div>
  </div>
</form>

<p class="text-body-secondary small mb-2"><?= e(t('results', $total)) ?></p>
<?php if (!$rows): ?>
  <div class="alert alert-warning"><i class="bi bi-exclamation-triangle-fill"></i> <?= e(t('no_results')) ?></div>
<?php else: ?>
<div class="card"><div class="table-responsive"><table class="table table-striped table-hover mb-0">
  <thead><tr>
    <th><?= e(t('f_socio')) ?></th><th>#</th><th><?= e(t('f_fecha')) ?></th><th><?= e(t('f_peso')) ?></th>
    <th class="d-none d-md-table-cell"><?= e(t('f_estatura')) ?></th><th class="d-none d-md-table-cell"><?= e(t('f_imc')) ?></th>
    <th class="d-none d-lg-table-cell"><?= e(t('f_grasa')) ?></th><th><?= e(t('f_objetivo')) ?></th>
    <th class="text-end"><?= e(t('actions')) ?></th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= e($r['socio']) ?></td><td><?= (int)$r['num_evaluacion'] ?></td><td><?= e($r['fecha']) ?></td><td><?= e($r['peso_kg']) ?></td>
      <td class="d-none d-md-table-cell"><?= (int)$r['estatura_cm'] ?></td><td class="d-none d-md-table-cell"><?= e($r['imc']) ?></td>
      <td class="d-none d-lg-table-cell"><?= e($r['porcentaje_grasa'] ?? '—') ?></td>
      <td><?= e(t('o_' . $r['objetivo'])) ?></td>
      <td class="text-end text-nowrap">
        <?php if (can('editar')): ?><a class="btn btn-sm btn-outline-primary" title="<?= e(t('btn_edit')) ?>" href="evaluacion_form.php?id_socio=<?= (int)$r['id_socio'] ?>&num=<?= (int)$r['num_evaluacion'] ?>"><i class="bi bi-pencil-fill"></i></a><?php endif; ?>
        <?php if (can('eliminar')): ?><button type="button" class="btn btn-sm btn-outline-danger" title="<?= e(t('btn_delete')) ?>" data-bs-toggle="modal" data-bs-target="#deleteModal"
          data-action="evaluacion_eliminar.php" data-msg="<?= e(t('confirm_eval', $r['num_evaluacion'], $r['socio'])) ?>"
          data-fields="<?= e(json_encode(['id_socio' => (int)$r['id_socio'], 'num_evaluacion' => (int)$r['num_evaluacion']])) ?>"><i class="bi bi-trash3-fill"></i></button><?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody></table></div></div>
<div class="mt-3"><?= pagination($total, $page, $per) ?></div>
<?php endif; ?>
<?php include __DIR__ . '/../app/views/footer.php'; ?>

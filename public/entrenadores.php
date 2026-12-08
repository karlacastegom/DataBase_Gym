<?php
require __DIR__ . '/../app/bootstrap.php';
require_perm('ver');
$per = 10;
$q    = trim((string)($_GET['q'] ?? ''));
$esp  = trim((string)($_GET['especialidad'] ?? ''));
$min  = ctype_digit((string)($_GET['min'] ?? '')) ? (int)$_GET['min'] : 0;

$where = []; $p = [];
if ($q !== '') {
    $where[] = '(e.nombre LIKE :q1 OR e.apellidos LIKE :q2 OR e.especialidad LIKE :q3)';
    foreach (['q1', 'q2', 'q3'] as $k) { $p[":$k"] = "%$q%"; }
}
if ($esp !== '') { $where[] = 'e.especialidad = :esp'; $p[':esp'] = $esp; }
$w = $where ? 'WHERE ' . implode(' AND ', $where) : '';
$having = $min > 0 ? 'HAVING COUNT(s.id_socio) >= :min' : '';
if ($min > 0) { $p[':min'] = $min; }

// LEFT JOIN + COUNT + GROUP BY + HAVING (filtro "mínimo de socios asignados")
$base = "SELECT e.*, COUNT(s.id_socio) AS n_socios FROM entrenadores e
         LEFT JOIN socios s ON s.id_entrenador = e.id_entrenador $w GROUP BY e.id_entrenador $having";
$st = $pdo->prepare("SELECT COUNT(*) FROM ($base) t");
$st->execute($p);
$total = (int)$st->fetchColumn();
$pages = max(1, (int)ceil($total / $per));
$page  = min(max(1, (int)($_GET['page'] ?? 1)), $pages);

$st = $pdo->prepare("$base ORDER BY n_socios DESC, e.apellidos, e.nombre LIMIT :lim OFFSET :off");
foreach ($p as $k => $v) { $st->bindValue($k, $v); }
$st->bindValue(':lim', $per, PDO::PARAM_INT);
$st->bindValue(':off', ($page - 1) * $per, PDO::PARAM_INT);
$st->execute();
$rows = $st->fetchAll();
$esps = $pdo->query('SELECT DISTINCT especialidad FROM entrenadores ORDER BY especialidad')->fetchAll(PDO::FETCH_COLUMN);

$pageTitle = t('trainers_title'); $active = 'entrenadores';
include __DIR__ . '/../app/views/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h1 class="h3 page-title mb-0"><?= e(t('trainers_title')) ?></h1>
  <?php if (can('crear')): ?><a href="entrenador_form.php" class="btn btn-accent"><i class="bi bi-person-plus-fill"></i> <?= e(t('new_trainer')) ?></a><?php endif; ?>
</div>
<form class="card card-body mb-3" method="get"><div class="row g-2">
  <div class="col-12 col-lg-4"><label class="form-label small"><?= e(t('search')) ?></label><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="<?= e(t('search_trainer_ph')) ?>"></div>
  <div class="col-6 col-lg-3"><label class="form-label small"><?= e(t('f_especialidad')) ?></label>
    <select class="form-select" name="especialidad"><option value=""><?= e(t('all_f')) ?></option>
    <?php foreach ($esps as $x): ?><option value="<?= e($x) ?>" <?= $esp === $x ? 'selected' : '' ?>><?= e($x) ?></option><?php endforeach; ?></select></div>
  <div class="col-6 col-lg-3"><label class="form-label small"><?= e(t('min_members')) ?></label><input type="number" min="0" class="form-control" name="min" value="<?= $min ?: '' ?>"></div>
  <div class="col-12 col-lg-2 d-flex align-items-end gap-2">
    <button class="btn btn-accent"><i class="bi bi-funnel-fill"></i></button><a class="btn btn-outline-secondary" href="entrenadores.php"><i class="bi bi-x-circle"></i> <?= e(t('clear')) ?></a></div>
</div></form>
<p class="text-body-secondary small mb-2"><?= e(t('results', $total)) ?></p>
<?php if (!$rows): ?><div class="alert alert-warning"><i class="bi bi-exclamation-triangle-fill"></i> <?= e(t('no_results')) ?></div>
<?php else: ?>
<div class="card"><div class="table-responsive"><table class="table table-striped table-hover mb-0">
  <thead><tr><th>ID</th><th><?= e(t('f_nombre')) ?></th><th><?= e(t('f_especialidad')) ?></th><th class="d-none d-md-table-cell"><?= e(t('f_telefono')) ?></th><th><?= e(t('f_n_socios')) ?></th><th class="text-end"><?= e(t('actions')) ?></th></tr></thead>
  <tbody><?php foreach ($rows as $r): $full = $r['nombre'] . ' ' . $r['apellidos']; ?>
    <tr><td><?= (int)$r['id_entrenador'] ?></td><td><?= e($full) ?></td><td><?= e($r['especialidad']) ?></td>
    <td class="d-none d-md-table-cell"><?= e($r['telefono'] ?? '—') ?></td>
    <td><a class="badge text-bg-secondary text-decoration-none" href="socios.php?entrenador=<?= (int)$r['id_entrenador'] ?>"><?= (int)$r['n_socios'] ?></a></td>
    <td class="text-end text-nowrap">
      <?php if (can('editar')): ?><a class="btn btn-sm btn-outline-primary" title="<?= e(t('btn_edit')) ?>" href="entrenador_form.php?id=<?= (int)$r['id_entrenador'] ?>"><i class="bi bi-pencil-fill"></i></a><?php endif; ?>
      <?php if (can('eliminar')): ?><button type="button" class="btn btn-sm btn-outline-danger" title="<?= e(t('btn_delete')) ?>" data-bs-toggle="modal" data-bs-target="#deleteModal"
        data-action="entrenador_eliminar.php" data-msg="<?= e(t('confirm_trainer', $full, $r['n_socios'])) ?>"
        data-fields="<?= e(json_encode(['id_entrenador' => (int)$r['id_entrenador']])) ?>"><i class="bi bi-trash3-fill"></i></button><?php endif; ?>
    </td></tr><?php endforeach; ?></tbody></table></div></div>
<div class="mt-3"><?= pagination($total, $page, $per) ?></div>
<?php endif; ?>
<?php include __DIR__ . '/../app/views/footer.php'; ?>

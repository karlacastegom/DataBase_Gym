<?php
require __DIR__ . '/../app/bootstrap.php';
require_perm('ver');

[$f, $w, $p] = socios_filters($_GET);
[$ord, $dir, $orderSql] = socios_order($_GET);
$pp = in_array((int)($_GET['pp'] ?? 10), [10, 25, 50], true) ? (int)$_GET['pp'] : 10;

$st = $pdo->prepare("SELECT COUNT(*) FROM socios s $w");
$st->execute($p);
$total = (int)$st->fetchColumn();
$pages = max(1, (int)ceil($total / $pp));
$page  = min(max(1, (int)($_GET['page'] ?? 1)), $pages);

$st = $pdo->prepare(socios_base_sql($w, $orderSql) . ' LIMIT :lim OFFSET :off');
foreach ($p as $k => $v) { $st->bindValue($k, $v); }
$st->bindValue(':lim', $pp, PDO::PARAM_INT);
$st->bindValue(':off', ($page - 1) * $pp, PDO::PARAM_INT);
$st->execute();
$rows = $st->fetchAll();

$planes = $pdo->query('SELECT id_plan, nombre FROM planes ORDER BY nombre')->fetchAll(PDO::FETCH_KEY_PAIR);
$ents   = $pdo->query("SELECT id_entrenador, CONCAT(nombre,' ',apellidos) FROM entrenadores ORDER BY nombre")->fetchAll(PDO::FETCH_KEY_PAIR);
$badge  = ['activo' => 'success', 'inactivo' => 'secondary', 'suspendido' => 'warning'];
$csvQs  = $_GET; unset($csvQs['page']);

$pageTitle = t('members_title'); $active = 'socios';
include __DIR__ . '/../app/views/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h1 class="h3 page-title mb-0"><?= e(t('members_title')) ?></h1>
  <div class="d-flex gap-2">
    <?php if (can('exportar')): ?><a href="socios_csv.php?<?= e(http_build_query($csvQs)) ?>" class="btn btn-outline-success"><i class="bi bi-filetype-csv"></i> <?= e(t('btn_export')) ?></a><?php endif; ?>
    <?php if (can('crear')): ?><a href="socio_form.php" class="btn btn-accent"><i class="bi bi-person-plus-fill"></i> <?= e(t('new_member')) ?></a><?php endif; ?>
  </div>
</div>

<form class="card card-body mb-3" method="get">
  <div class="row g-2">
    <div class="col-12 col-lg-4"><label class="form-label small"><?= e(t('search')) ?></label>
      <input class="form-control" name="q" value="<?= e($f['q']) ?>" placeholder="<?= e(t('search_ph')) ?>"></div>
    <div class="col-6 col-lg-2"><label class="form-label small"><?= e(t('f_plan')) ?></label>
      <select class="form-select" name="plan"><option value=""><?= e(t('all')) ?></option>
      <?php foreach ($planes as $id => $n): ?><option value="<?= $id ?>" <?= $f['plan'] === (int)$id ? 'selected' : '' ?>><?= e($n) ?></option><?php endforeach; ?></select></div>
    <div class="col-6 col-lg-3"><label class="form-label small"><?= e(t('f_entrenador')) ?></label>
      <select class="form-select" name="entrenador"><option value=""><?= e(t('all')) ?></option>
      <?php foreach ($ents as $id => $n): ?><option value="<?= $id ?>" <?= $f['entrenador'] === (int)$id ? 'selected' : '' ?>><?= e($n) ?></option><?php endforeach; ?></select></div>
    <div class="col-6 col-lg-3"><label class="form-label small"><?= e(t('f_estatus')) ?></label>
      <select class="form-select" name="estatus"><option value=""><?= e(t('all')) ?></option>
      <?php foreach (ESTATUS as $v): ?><option value="<?= $v ?>" <?= $f['estatus'] === $v ? 'selected' : '' ?>><?= e(t('s_' . $v)) ?></option><?php endforeach; ?></select></div>
    <div class="col-6 col-lg-2"><label class="form-label small"><?= e(t('f_genero')) ?></label>
      <select class="form-select" name="genero"><option value=""><?= e(t('all')) ?></option>
      <?php foreach (GENEROS as $v): ?><option value="<?= $v ?>" <?= $f['genero'] === $v ? 'selected' : '' ?>><?= e(t('g_' . $v)) ?></option><?php endforeach; ?></select></div>
    <div class="col-6 col-lg-2"><label class="form-label small"><?= e(t('date_from')) ?></label><input type="date" class="form-control" name="desde" value="<?= e($f['desde']) ?>"></div>
    <div class="col-6 col-lg-2"><label class="form-label small"><?= e(t('date_to')) ?></label><input type="date" class="form-control" name="hasta" value="<?= e($f['hasta']) ?>"></div>
    <div class="col-6 col-lg-2"><label class="form-label small"><?= e(t('sort_by')) ?></label>
      <select class="form-select" name="orden">
        <?php foreach (['id' => 'ID', 'nombre' => t('f_nombre'), 'email' => t('f_email'), 'plan' => t('f_plan'), 'estatus' => t('f_estatus'), 'inscripcion' => t('f_fecha_inscripcion')] as $k => $lbl): ?>
          <option value="<?= $k ?>" <?= $ord === $k ? 'selected' : '' ?>><?= e($lbl) ?></option><?php endforeach; ?></select></div>
    <div class="col-6 col-lg-2"><label class="form-label small">&nbsp;</label>
      <select class="form-select" name="dir"><option value="asc" <?= $dir === 'asc' ? 'selected' : '' ?>><?= e(t('order_asc')) ?></option>
      <option value="desc" <?= $dir === 'desc' ? 'selected' : '' ?>><?= e(t('order_desc')) ?></option></select></div>
    <div class="col-6 col-lg-2"><label class="form-label small"><?= e(t('per_page')) ?></label>
      <select class="form-select" name="pp"><?php foreach ([10, 25, 50] as $n): ?><option value="<?= $n ?>" <?= $pp === $n ? 'selected' : '' ?>><?= $n ?></option><?php endforeach; ?></select></div>
    <div class="col-12 d-flex gap-2">
      <button class="btn btn-accent"><i class="bi bi-funnel-fill"></i> <?= e(t('apply')) ?></button>
      <a class="btn btn-outline-secondary" href="socios.php"><i class="bi bi-x-circle"></i> <?= e(t('clear')) ?></a></div>
  </div>
</form>

<p class="text-body-secondary small mb-2"><i class="bi bi-list-check"></i> <?= e(t('results', $total)) ?></p>
<?php if (!$rows): ?>
  <div class="alert alert-warning"><i class="bi bi-exclamation-triangle-fill"></i> <?= e(t('no_results')) ?></div>
<?php else: ?>
<div class="card"><div class="table-responsive"><table class="table table-striped table-hover mb-0">
  <thead><tr>
    <th><?= sort_th('id', 'ID', $ord, $dir) ?></th><th><?= sort_th('nombre', t('f_nombre'), $ord, $dir) ?></th>
    <th class="d-none d-md-table-cell"><?= sort_th('email', t('f_email'), $ord, $dir) ?></th>
    <th><?= sort_th('plan', t('f_plan'), $ord, $dir) ?></th>
    <th class="d-none d-lg-table-cell"><?= e(t('f_entrenador')) ?></th>
    <th class="d-none d-lg-table-cell"><?= sort_th('inscripcion', t('f_fecha_inscripcion'), $ord, $dir) ?></th>
    <th><?= sort_th('estatus', t('f_estatus'), $ord, $dir) ?></th>
    <th class="text-end"><?= e(t('actions')) ?></th></tr></thead>
  <tbody>
  <?php foreach ($rows as $s): $full = trim($s['nombre'] . ' ' . $s['apellido_paterno'] . ' ' . $s['apellido_materno']); ?>
    <tr>
      <td><?= (int)$s['id_socio'] ?></td><td><?= e($full) ?></td>
      <td class="d-none d-md-table-cell"><?= e($s['email']) ?></td><td><?= e($s['plan']) ?></td>
      <td class="d-none d-lg-table-cell"><?= e($s['entrenador'] ?? '—') ?></td>
      <td class="d-none d-lg-table-cell"><?= e($s['fecha_inscripcion']) ?></td>
      <td><span class="badge text-bg-<?= $badge[$s['estatus']] ?>"><?= e(t('s_' . $s['estatus'])) ?></span></td>
      <td class="text-end text-nowrap">
        <a class="btn btn-sm btn-outline-secondary" title="<?= e(t('btn_view')) ?>" href="socio_ver.php?id=<?= (int)$s['id_socio'] ?>"><i class="bi bi-eye-fill"></i></a>
        <?php if (can('crear')): ?><a class="btn btn-sm btn-outline-success" title="<?= e(t('btn_add_eval')) ?>" href="evaluacion_form.php?id_socio=<?= (int)$s['id_socio'] ?>"><i class="bi bi-clipboard2-plus-fill"></i></a><?php endif; ?>
        <?php if (can('editar')): ?><a class="btn btn-sm btn-outline-primary" title="<?= e(t('btn_edit')) ?>" href="socio_form.php?id=<?= (int)$s['id_socio'] ?>"><i class="bi bi-pencil-fill"></i></a><?php endif; ?>
        <?php if (can('eliminar')): ?><button type="button" class="btn btn-sm btn-outline-danger" title="<?= e(t('btn_delete')) ?>" data-bs-toggle="modal" data-bs-target="#deleteModal"
          data-action="socio_eliminar.php" data-msg="<?= e(t('confirm_member', $full)) ?>"
          data-fields="<?= e(json_encode(['id_socio' => (int)$s['id_socio']])) ?>"><i class="bi bi-trash3-fill"></i></button><?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody></table></div></div>
<div class="mt-3"><?= pagination($total, $page, $pp) ?></div>
<?php endif; ?>
<?php include __DIR__ . '/../app/views/footer.php'; ?>

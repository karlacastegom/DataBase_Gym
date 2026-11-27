<?php
require __DIR__ . '/../app/bootstrap.php';
$per = 10;
$q      = trim((string)($_GET['q'] ?? ''));
$plan   = ctype_digit((string)($_GET['plan'] ?? '')) ? (int)$_GET['plan'] : 0;
$ent    = ctype_digit((string)($_GET['entrenador'] ?? '')) ? (int)$_GET['entrenador'] : 0;
$est    = in_array($_GET['estatus'] ?? '', ESTATUS, true) ? $_GET['estatus'] : '';
$gen    = in_array($_GET['genero'] ?? '', GENEROS, true) ? $_GET['genero'] : '';
$desde  = valid_date((string)($_GET['desde'] ?? '')) ? $_GET['desde'] : '';
$hasta  = valid_date((string)($_GET['hasta'] ?? '')) ? $_GET['hasta'] : '';

$where = []; $p = [];
if ($q !== '') {
    $where[] = '(s.nombre LIKE :q1 OR s.apellido_paterno LIKE :q2 OR s.apellido_materno LIKE :q3 OR s.email LIKE :q4)';
    foreach (['q1','q2','q3','q4'] as $k) { $p[":$k"] = "%$q%"; }
}
if ($plan)  { $where[] = 's.id_plan = :plan';           $p[':plan'] = $plan; }
if ($ent)   { $where[] = 's.id_entrenador = :ent';      $p[':ent'] = $ent; }
if ($est)   { $where[] = 's.estatus = :est';            $p[':est'] = $est; }
if ($gen)   { $where[] = 's.genero = :gen';             $p[':gen'] = $gen; }
if ($desde) { $where[] = 's.fecha_inscripcion >= :d1';  $p[':d1'] = $desde; }
if ($hasta) { $where[] = 's.fecha_inscripcion <= :d2';  $p[':d2'] = $hasta; }
$w = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$st = $pdo->prepare("SELECT COUNT(*) FROM socios s $w");
$st->execute($p);
$total = (int)$st->fetchColumn();
$pages = max(1, (int)ceil($total / $per));
$page  = min(max(1, (int)($_GET['page'] ?? 1)), $pages);

$st = $pdo->prepare("SELECT s.*, p.nombre AS plan, CONCAT(e.nombre,' ',e.apellidos) AS entrenador
                     FROM socios s
                     JOIN planes p ON p.id_plan = s.id_plan
                     LEFT JOIN entrenadores e ON e.id_entrenador = s.id_entrenador
                     $w ORDER BY s.id_socio DESC LIMIT :lim OFFSET :off");
foreach ($p as $k => $v) { $st->bindValue($k, $v); }
$st->bindValue(':lim', $per, PDO::PARAM_INT);
$st->bindValue(':off', ($page - 1) * $per, PDO::PARAM_INT);
$st->execute();
$rows = $st->fetchAll();

$planes = $pdo->query('SELECT id_plan, nombre FROM planes ORDER BY nombre')->fetchAll(PDO::FETCH_KEY_PAIR);
$ents   = $pdo->query("SELECT id_entrenador, CONCAT(nombre,' ',apellidos) FROM entrenadores ORDER BY nombre")->fetchAll(PDO::FETCH_KEY_PAIR);
$badge  = ['activo' => 'success', 'inactivo' => 'secondary', 'suspendido' => 'warning'];

$pageTitle = t('members_title'); $active = 'socios';
include __DIR__ . '/../app/views/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h1 class="h3 page-title mb-0"><?= e(t('members_title')) ?></h1>
  <a href="socio_form.php" class="btn btn-accent"><i class="bi bi-person-plus-fill"></i> <?= e(t('new_member')) ?></a>
</div>

<form class="card card-body mb-3" method="get">
  <div class="row g-2">
    <div class="col-12 col-lg-4"><label class="form-label small"><?= e(t('search')) ?></label>
      <input class="form-control" name="q" value="<?= e($q) ?>" placeholder="<?= e(t('search_ph')) ?>"></div>
    <div class="col-6 col-lg-2"><label class="form-label small"><?= e(t('f_plan')) ?></label>
      <select class="form-select" name="plan"><option value=""><?= e(t('all')) ?></option>
      <?php foreach ($planes as $id => $n): ?><option value="<?= $id ?>" <?= $plan === (int)$id ? 'selected' : '' ?>><?= e($n) ?></option><?php endforeach; ?></select></div>
    <div class="col-6 col-lg-3"><label class="form-label small"><?= e(t('f_entrenador')) ?></label>
      <select class="form-select" name="entrenador"><option value=""><?= e(t('all')) ?></option>
      <?php foreach ($ents as $id => $n): ?><option value="<?= $id ?>" <?= $ent === (int)$id ? 'selected' : '' ?>><?= e($n) ?></option><?php endforeach; ?></select></div>
    <div class="col-6 col-lg-3"><label class="form-label small"><?= e(t('f_estatus')) ?></label>
      <select class="form-select" name="estatus"><option value=""><?= e(t('all')) ?></option>
      <?php foreach (ESTATUS as $v): ?><option value="<?= $v ?>" <?= $est === $v ? 'selected' : '' ?>><?= e(t('s_' . $v)) ?></option><?php endforeach; ?></select></div>
    <div class="col-6 col-lg-2"><label class="form-label small"><?= e(t('f_genero')) ?></label>
      <select class="form-select" name="genero"><option value=""><?= e(t('all')) ?></option>
      <?php foreach (GENEROS as $v): ?><option value="<?= $v ?>" <?= $gen === $v ? 'selected' : '' ?>><?= e(t('g_' . $v)) ?></option><?php endforeach; ?></select></div>
    <div class="col-6 col-lg-3"><label class="form-label small"><?= e(t('date_from')) ?></label><input type="date" class="form-control" name="desde" value="<?= e($desde) ?>"></div>
    <div class="col-6 col-lg-3"><label class="form-label small"><?= e(t('date_to')) ?></label><input type="date" class="form-control" name="hasta" value="<?= e($hasta) ?>"></div>
    <div class="col-12 col-lg-4 d-flex align-items-end gap-2">
      <button class="btn btn-accent"><i class="bi bi-funnel-fill"></i> <?= e(t('apply')) ?></button>
      <a class="btn btn-outline-secondary" href="socios.php"><i class="bi bi-x-circle"></i> <?= e(t('clear')) ?></a></div>
  </div>
</form>

<p class="text-body-secondary small mb-2"><?= e(t('results', $total)) ?></p>
<?php if (!$rows): ?>
  <div class="alert alert-warning"><i class="bi bi-exclamation-triangle-fill"></i> <?= e(t('no_results')) ?></div>
<?php else: ?>
<div class="card"><div class="table-responsive"><table class="table table-striped table-hover mb-0">
  <thead><tr>
    <th>ID</th><th><?= e(t('f_nombre')) ?></th><th class="d-none d-md-table-cell"><?= e(t('f_email')) ?></th>
    <th class="d-none d-lg-table-cell"><?= e(t('f_telefono')) ?></th><th><?= e(t('f_plan')) ?></th>
    <th class="d-none d-lg-table-cell"><?= e(t('f_entrenador')) ?></th><th><?= e(t('f_estatus')) ?></th>
    <th class="text-end"><?= e(t('actions')) ?></th></tr></thead>
  <tbody>
  <?php foreach ($rows as $s): $full = trim($s['nombre'] . ' ' . $s['apellido_paterno'] . ' ' . $s['apellido_materno']); ?>
    <tr>
      <td><?= (int)$s['id_socio'] ?></td>
      <td><?= e($full) ?></td>
      <td class="d-none d-md-table-cell"><?= e($s['email']) ?></td>
      <td class="d-none d-lg-table-cell"><?= e($s['telefono']) ?></td>
      <td><?= e($s['plan']) ?></td>
      <td class="d-none d-lg-table-cell"><?= e($s['entrenador'] ?? '—') ?></td>
      <td><span class="badge text-bg-<?= $badge[$s['estatus']] ?>"><?= e(t('s_' . $s['estatus'])) ?></span></td>
      <td class="text-end text-nowrap">
        <a class="btn btn-sm btn-outline-success" title="<?= e(t('btn_add_eval')) ?>" href="evaluacion_form.php?id_socio=<?= (int)$s['id_socio'] ?>"><i class="bi bi-clipboard2-plus-fill"></i></a>
        <a class="btn btn-sm btn-outline-primary" title="<?= e(t('btn_edit')) ?>" href="socio_form.php?id=<?= (int)$s['id_socio'] ?>"><i class="bi bi-pencil-fill"></i></a>
        <button type="button" class="btn btn-sm btn-outline-danger" title="<?= e(t('btn_delete')) ?>" data-bs-toggle="modal" data-bs-target="#deleteModal"
          data-action="socio_eliminar.php" data-msg="<?= e(t('confirm_member', $full)) ?>"
          data-fields="<?= e(json_encode(['id_socio' => (int)$s['id_socio']])) ?>"><i class="bi bi-trash3-fill"></i></button>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody></table></div></div>
<div class="mt-3"><?= pagination($total, $page, $per) ?></div>
<?php endif; ?>
<?php include __DIR__ . '/../app/views/footer.php'; ?>

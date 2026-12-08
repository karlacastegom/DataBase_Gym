<?php
require __DIR__ . '/../app/bootstrap.php';
require_perm('usuarios');
$rows = $pdo->query('SELECT id_usuario, nombre, usuario, rol, activo, creado_en FROM usuarios ORDER BY rol, nombre')->fetchAll();
$me = current_user()['id'];
$pageTitle = t('users_title'); $active = 'usuarios';
include __DIR__ . '/../app/views/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h1 class="h3 page-title mb-0"><?= e(t('users_title')) ?></h1>
  <a href="usuario_form.php" class="btn btn-accent"><i class="bi bi-person-plus-fill"></i> <?= e(t('new_user')) ?></a>
</div>
<div class="card"><div class="table-responsive"><table class="table table-striped table-hover mb-0">
  <thead><tr><th>ID</th><th><?= e(t('f_nombre_completo')) ?></th><th><?= e(t('f_usuario')) ?></th><th><?= e(t('f_rol')) ?></th><th><?= e(t('f_activo')) ?></th><th class="d-none d-md-table-cell"><?= e(t('created')) ?></th><th class="text-end"><?= e(t('actions')) ?></th></tr></thead>
  <tbody><?php foreach ($rows as $r): ?>
    <tr><td><?= (int)$r['id_usuario'] ?></td><td><?= e($r['nombre']) ?></td><td>@<?= e($r['usuario']) ?></td>
    <td><span class="badge text-bg-<?= $r['rol'] === 'admin' ? 'warning' : 'info' ?>"><?= e(t('role_' . $r['rol'])) ?></span></td>
    <td><?= (int)$r['activo'] ? '<i class="bi bi-check-circle-fill text-success"></i>' : '<i class="bi bi-x-circle-fill text-secondary"></i>' ?> <?= e(t((int)$r['activo'] ? 'yes' : 'no')) ?></td>
    <td class="d-none d-md-table-cell"><?= e($r['creado_en']) ?></td>
    <td class="text-end text-nowrap">
      <a class="btn btn-sm btn-outline-primary" title="<?= e(t('btn_edit')) ?>" href="usuario_form.php?id=<?= (int)$r['id_usuario'] ?>"><i class="bi bi-pencil-fill"></i></a>
      <?php if ((int)$r['id_usuario'] !== $me): ?><button type="button" class="btn btn-sm btn-outline-danger" title="<?= e(t('btn_delete')) ?>" data-bs-toggle="modal" data-bs-target="#deleteModal"
        data-action="usuario_eliminar.php" data-msg="<?= e(t('confirm_user', $r['usuario'])) ?>"
        data-fields="<?= e(json_encode(['id_usuario' => (int)$r['id_usuario']])) ?>"><i class="bi bi-trash3-fill"></i></button><?php endif; ?>
    </td></tr><?php endforeach; ?></tbody></table></div></div>
<?php include __DIR__ . '/../app/views/footer.php'; ?>

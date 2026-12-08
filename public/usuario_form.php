<?php
require __DIR__ . '/../app/bootstrap.php';
require_perm('usuarios');
$id = ctype_digit((string)($_GET['id'] ?? '')) ? (int)$_GET['id'] : 0;
$errors = $_SESSION['errors'] ?? []; $old = $_SESSION['old'] ?? null;
unset($_SESSION['errors'], $_SESSION['old']);
$d = ['nombre' => '', 'usuario' => '', 'rol' => 'operador', 'activo' => 1];
if ($id) {
    $st = $pdo->prepare('SELECT nombre, usuario, rol, activo FROM usuarios WHERE id_usuario = ?');
    $st->execute([$id]);
    $row = $st->fetch();
    if (!$row) { flash('danger', t('err_not_found')); redirect('usuarios.php'); }
    $d = $row;
}
if ($old) { $d = array_merge($d, $old); }
$title = $id ? t('edit_user') : t('new_user');
$pageTitle = $title; $active = 'usuarios';
$roles = ['admin' => t('role_admin'), 'operador' => t('role_operador')];
include __DIR__ . '/../app/views/header.php';
?>
<h1 class="h3 page-title mb-3"><?= e($title) ?></h1>
<form method="post" action="usuario_guardar.php" class="card card-body needs-validation" novalidate autocomplete="off">
  <?= csrf_field() ?><input type="hidden" name="id_usuario" value="<?= $id ?>">
  <div class="row g-3">
    <?= input_field('nombre', t('f_nombre_completo'), $d['nombre'], ['required' => 1, 'maxlength' => 80, 'minlength' => 2], $errors) ?>
    <?= input_field('usuario', t('f_usuario'), $d['usuario'], ['required' => 1, 'maxlength' => 30, 'pattern' => '[A-Za-z0-9_.\\-]{3,30}', 'fb' => 'v_user'], $errors) ?>
    <?= select_field('rol', t('f_rol'), $roles, $d['rol'], ['required' => 1, 'fb' => 'v_role'], $errors) ?>
    <div class="col-md-6 d-flex align-items-end"><div class="form-check form-switch mb-2">
      <input class="form-check-input" type="checkbox" role="switch" id="f_activo" name="activo" <?= (int)$d['activo'] ? 'checked' : '' ?>>
      <label class="form-check-label" for="f_activo"><?= e(t('f_activo')) ?></label></div></div>
    <?= input_field('password', t('f_password'), '', ['type' => 'password', 'minlength' => 8, 'maxlength' => 72, 'fb' => 'v_pass'] + ($id ? [] : ['required' => 1]), $errors) ?>
    <?= input_field('password2', t('f_password2'), '', ['type' => 'password', 'minlength' => 8, 'maxlength' => 72, 'fb' => 'v_pass_match'] + ($id ? [] : ['required' => 1]), $errors) ?>
  </div>
  <?php if ($id): ?><p class="text-body-secondary small mt-3 mb-0"><i class="bi bi-info-circle"></i> <?= e(t('pass_hint_edit')) ?></p><?php endif; ?>
  <div class="d-flex gap-2 mt-3"><button class="btn btn-accent"><i class="bi bi-save-fill"></i> <?= e(t('btn_save')) ?></button>
  <a class="btn btn-outline-secondary" href="usuarios.php"><?= e(t('btn_cancel')) ?></a></div>
</form>
<?php include __DIR__ . '/../app/views/footer.php'; ?>

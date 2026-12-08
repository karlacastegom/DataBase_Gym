<?php
require __DIR__ . '/../app/bootstrap.php';
$id = ctype_digit((string)($_GET['id'] ?? '')) ? (int)$_GET['id'] : 0;
require_perm($id ? 'editar' : 'crear');
$errors = $_SESSION['errors'] ?? []; $old = $_SESSION['old'] ?? null;
unset($_SESSION['errors'], $_SESSION['old']);
$d = ['nombre' => '', 'apellidos' => '', 'especialidad' => '', 'telefono' => ''];
if ($id) {
    $st = $pdo->prepare('SELECT * FROM entrenadores WHERE id_entrenador = ?');
    $st->execute([$id]);
    $row = $st->fetch();
    if (!$row) { flash('danger', t('err_not_found')); redirect('entrenadores.php'); }
    $d = array_map(fn($v) => $v ?? '', $row);
}
if ($old) { $d = array_merge($d, $old); }
$title = $id ? t('edit_trainer') : t('new_trainer');
$pageTitle = $title; $active = 'entrenadores';
$nameAttr = ['maxlength' => 80, 'pattern' => "[\\p{L} .'\\-]+", 'fb' => 'v_name', 'required' => 1];
include __DIR__ . '/../app/views/header.php';
?>
<h1 class="h3 page-title mb-3"><?= e($title) ?></h1>
<form method="post" action="entrenador_guardar.php" class="card card-body needs-validation" novalidate>
  <?= csrf_field() ?><input type="hidden" name="id_entrenador" value="<?= $id ?>">
  <div class="row g-3">
    <?= input_field('nombre', t('f_nombre'), $d['nombre'], $nameAttr, $errors) ?>
    <?= input_field('apellidos', t('f_apellidos'), $d['apellidos'], $nameAttr, $errors) ?>
    <?= input_field('especialidad', t('f_especialidad'), $d['especialidad'], ['required' => 1, 'minlength' => 2, 'maxlength' => 60, 'fb' => 'v_spec'], $errors) ?>
    <?= input_field('telefono', t('f_telefono'), $d['telefono'], ['type' => 'tel', 'pattern' => '[0-9 \\-\\+\\(\\)]{10,15}', 'maxlength' => 15, 'fb' => 'v_phone'], $errors) ?>
  </div>
  <p class="text-body-secondary small mt-3 mb-0"><?= e(t('required_note')) ?></p>
  <div class="d-flex gap-2 mt-3"><button class="btn btn-accent"><i class="bi bi-save-fill"></i> <?= e(t('btn_save')) ?></button>
  <a class="btn btn-outline-secondary" href="entrenadores.php"><?= e(t('btn_cancel')) ?></a></div>
</form>
<?php include __DIR__ . '/../app/views/footer.php'; ?>

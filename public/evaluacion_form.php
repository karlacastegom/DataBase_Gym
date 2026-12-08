<?php
require __DIR__ . '/../app/bootstrap.php';
require_login();
$idSocio = ctype_digit((string)($_GET['id_socio'] ?? '')) ? (int)$_GET['id_socio'] : 0;
$num     = ctype_digit((string)($_GET['num'] ?? '')) ? (int)$_GET['num'] : 0;
$editing = $idSocio && $num;
require_perm($editing ? 'editar' : 'crear');
$errors = $_SESSION['errors'] ?? []; $old = $_SESSION['old'] ?? null;
unset($_SESSION['errors'], $_SESSION['old']);

$ev = ['id_socio' => $idSocio ?: '', 'fecha' => date('Y-m-d'), 'peso_kg' => '', 'estatura_cm' => '', 'porcentaje_grasa' => '',
       'presion_arterial' => '', 'objetivo' => '', 'observaciones' => ''];
if ($editing) {
    $st = $pdo->prepare('SELECT * FROM evaluaciones_fisicas WHERE id_socio = ? AND num_evaluacion = ?');
    $st->execute([$idSocio, $num]);
    $row = $st->fetch();
    if (!$row) { flash('danger', t('err_not_found')); redirect('evaluaciones.php'); }
    $ev = array_map(fn($v) => $v ?? '', $row);
}
if ($old) { $ev = array_merge($ev, $old); }

$socios = $pdo->query("SELECT id_socio, CONCAT(id_socio,' · ',nombre,' ',apellido_paterno) FROM socios ORDER BY nombre, apellido_paterno")->fetchAll(PDO::FETCH_KEY_PAIR);
$title = $editing ? t('edit_eval') : t('new_eval');
$pageTitle = $title; $active = 'evals';
include __DIR__ . '/../app/views/header.php';
?>
<h1 class="h3 page-title mb-3"><?= e($title) ?><?= $editing ? ' #' . $num : '' ?></h1>
<form method="post" action="evaluacion_guardar.php" class="card card-body needs-validation" novalidate>
  <?= csrf_field() ?>
  <?php if ($editing): ?>
    <input type="hidden" name="id_socio" value="<?= $idSocio ?>"><input type="hidden" name="num_evaluacion" value="<?= $num ?>">
  <?php endif; ?>
  <div class="row g-3">
    <?= select_field('id_socio', t('f_socio'), $socios, $ev['id_socio'], ['required' => 1, 'blank' => t('f_choose'), 'disabled' => $editing, 'col' => 'col-md-6'], $errors) ?>
    <?= input_field('fecha', t('f_fecha'), $ev['fecha'], ['type' => 'date', 'required' => 1, 'max' => date('Y-m-d'), 'fb' => 'v_date_future', 'col' => 'col-md-6'], $errors) ?>
    <?= input_field('peso_kg', t('f_peso'), $ev['peso_kg'], ['type' => 'number', 'step' => '0.01', 'min' => 20, 'max' => 300, 'required' => 1, 'fb' => 'v_weight', 'col' => 'col-md-3'], $errors) ?>
    <?= input_field('estatura_cm', t('f_estatura'), $ev['estatura_cm'], ['type' => 'number', 'step' => '1', 'min' => 100, 'max' => 250, 'required' => 1, 'fb' => 'v_height', 'col' => 'col-md-3'], $errors) ?>
    <?= input_field('porcentaje_grasa', t('f_grasa'), $ev['porcentaje_grasa'], ['type' => 'number', 'step' => '0.1', 'min' => 2, 'max' => 60, 'fb' => 'v_fat', 'col' => 'col-md-3'], $errors) ?>
    <?= input_field('presion_arterial', t('f_presion'), $ev['presion_arterial'], ['pattern' => '\\d{2,3}/\\d{2,3}', 'maxlength' => 10, 'placeholder' => '120/80', 'fb' => 'v_bp', 'col' => 'col-md-3'], $errors) ?>
    <?= select_field('objetivo', t('f_objetivo'), enum_options('o_', OBJETIVOS), $ev['objetivo'], ['required' => 1, 'blank' => t('f_choose'), 'col' => 'col-md-12'], $errors) ?>
    <?= input_field('observaciones', t('f_observaciones'), $ev['observaciones'], ['type' => 'textarea', 'rows' => 3, 'maxlength' => 255, 'fb' => 'v_max255', 'col' => 'col-12'], $errors) ?>
  </div>
  <p class="text-body-secondary small mt-3 mb-0"><?= e(t('required_note')) ?></p>
  <div class="d-flex gap-2 mt-3">
    <button class="btn btn-accent"><i class="bi bi-save-fill"></i> <?= e(t('btn_save')) ?></button>
    <a class="btn btn-outline-secondary" href="evaluaciones.php"><?= e(t('btn_cancel')) ?></a>
  </div>
</form>
<?php include __DIR__ . '/../app/views/footer.php'; ?>

<?php
require __DIR__ . '/../app/bootstrap.php';
require_login();
$id = ctype_digit((string)($_GET['id'] ?? '')) ? (int)$_GET['id'] : 0;
require_perm($id ? 'editar' : 'crear');
$errors = $_SESSION['errors'] ?? []; $old = $_SESSION['old'] ?? null;
unset($_SESSION['errors'], $_SESSION['old']);

$s = ['nombre'=>'','apellido_paterno'=>'','apellido_materno'=>'','fecha_nacimiento'=>'','genero'=>'','telefono'=>'','email'=>'',
      'direccion'=>'','fecha_inscripcion'=>date('Y-m-d'),'estatus'=>'activo','id_plan'=>'','id_entrenador'=>''];
if ($id) {
    $st = $pdo->prepare('SELECT * FROM socios WHERE id_socio = ?');
    $st->execute([$id]);
    $row = $st->fetch();
    if (!$row) { flash('danger', t('err_not_found')); redirect('socios.php'); }
    $s = array_map(fn($v) => $v ?? '', $row);
}
if ($old) { $s = array_merge($s, $old); }

$planes = $pdo->query('SELECT id_plan, nombre FROM planes ORDER BY nombre')->fetchAll(PDO::FETCH_KEY_PAIR);
$ents   = $pdo->query("SELECT id_entrenador, CONCAT(nombre,' ',apellidos) FROM entrenadores ORDER BY nombre")->fetchAll(PDO::FETCH_KEY_PAIR);
$title  = $id ? t('edit_member') : t('new_member');
$pageTitle = $title; $active = 'socios';
$nameAttr = ['maxlength' => 60, 'pattern' => "[\\p{L} .'\\-]+", 'fb' => 'v_name'];
include __DIR__ . '/../app/views/header.php';
?>
<h1 class="h3 page-title mb-3"><?= e($title) ?></h1>
<form method="post" action="socio_guardar.php" class="card card-body needs-validation" novalidate>
  <?= csrf_field() ?>
  <input type="hidden" name="id_socio" value="<?= $id ?>">
  <div class="row g-3">
    <?= input_field('nombre', t('f_nombre'), $s['nombre'], $nameAttr + ['required' => 1, 'col' => 'col-md-4'], $errors) ?>
    <?= input_field('apellido_paterno', t('f_apellido_paterno'), $s['apellido_paterno'], $nameAttr + ['required' => 1, 'col' => 'col-md-4'], $errors) ?>
    <?= input_field('apellido_materno', t('f_apellido_materno'), $s['apellido_materno'], $nameAttr + ['col' => 'col-md-4'], $errors) ?>
    <?= input_field('fecha_nacimiento', t('f_fecha_nacimiento'), $s['fecha_nacimiento'], ['type' => 'date', 'required' => 1, 'max' => date('Y-m-d'), 'fb' => 'v_date', 'col' => 'col-md-4'], $errors) ?>
    <?= select_field('genero', t('f_genero'), enum_options('g_', GENEROS), $s['genero'], ['required' => 1, 'blank' => t('f_choose'), 'col' => 'col-md-4'], $errors) ?>
    <?= input_field('telefono', t('f_telefono'), $s['telefono'], ['type' => 'tel', 'required' => 1, 'pattern' => '[0-9 \\-\\+\\(\\)]{10,15}', 'maxlength' => 15, 'fb' => 'v_phone', 'col' => 'col-md-4'], $errors) ?>
    <?= input_field('email', t('f_email'), $s['email'], ['type' => 'email', 'required' => 1, 'maxlength' => 100, 'fb' => 'v_email', 'col' => 'col-md-6'], $errors) ?>
    <?= input_field('direccion', t('f_direccion'), $s['direccion'], ['maxlength' => 150, 'fb' => 'v_max150', 'col' => 'col-md-6'], $errors) ?>
    <?= input_field('fecha_inscripcion', t('f_fecha_inscripcion'), $s['fecha_inscripcion'], ['type' => 'date', 'required' => 1, 'max' => date('Y-m-d'), 'fb' => 'v_date_future', 'col' => 'col-md-3'], $errors) ?>
    <?= select_field('estatus', t('f_estatus'), enum_options('s_', ESTATUS), $s['estatus'], ['required' => 1, 'col' => 'col-md-3'], $errors) ?>
    <?= select_field('id_plan', t('f_plan'), $planes, $s['id_plan'], ['required' => 1, 'blank' => t('f_choose'), 'col' => 'col-md-3'], $errors) ?>
    <?= select_field('id_entrenador', t('f_entrenador'), $ents, $s['id_entrenador'], ['blank' => t('f_none'), 'col' => 'col-md-3'], $errors) ?>
  </div>
  <p class="text-body-secondary small mt-3 mb-0"><?= e(t('required_note')) ?></p>
  <div class="d-flex gap-2 mt-3">
    <button class="btn btn-accent"><i class="bi bi-save-fill"></i> <?= e(t('btn_save')) ?></button>
    <a class="btn btn-outline-secondary" href="socios.php"><?= e(t('btn_cancel')) ?></a>
  </div>
</form>
<?php include __DIR__ . '/../app/views/footer.php'; ?>

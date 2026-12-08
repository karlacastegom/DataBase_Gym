<?php
require __DIR__ . '/../app/bootstrap.php';
if (current_user()) { redirect('index.php'); }

$err = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check('login.php');
    $u = trim((string)($_POST['usuario'] ?? ''));
    $p = (string)($_POST['password'] ?? '');
    if (($_SESSION['lock_until'] ?? 0) > time()) {
        $err = 'err_locked';
    } elseif ($u === '' || $p === '') {
        $err = 'err_login';
    } else {
        $st = $pdo->prepare('SELECT * FROM usuarios WHERE usuario = ? AND activo = 1');
        $st->execute([$u]);
        $row = $st->fetch();
        // Se verifica siempre un hash (aunque el usuario no exista) para no revelar si la cuenta existe
        $hash = $row['password_hash'] ?? password_hash('dummy-password', PASSWORD_DEFAULT);
        if ($row && password_verify($p, $hash)) {
            session_regenerate_id(true);           // evita fijación de sesión
            unset($_SESSION['fails'], $_SESSION['lock_until'], $_SESSION['csrf']);
            $_SESSION['user'] = ['id' => (int)$row['id_usuario'], 'nombre' => $row['nombre'], 'usuario' => $row['usuario'], 'rol' => $row['rol']];
            $_SESSION['last'] = time();
            redirect('index.php');
        }
        $_SESSION['fails'] = ($_SESSION['fails'] ?? 0) + 1;
        if ($_SESSION['fails'] >= 5) { $_SESSION['lock_until'] = time() + 60; $_SESSION['fails'] = 0; }
        $err = 'err_login';
    }
}
$pageTitle = t('login_title'); $authLayout = true;
include __DIR__ . '/../app/views/header.php';
?>
<div class="card shadow-lg">
  <div class="card-body p-4">
    <div class="text-center mb-3">
      <span class="text-body"><?= logo_svg(56) ?></span>
      <h1 class="h4 mt-2 mb-0"><?= e(t('app_name')) ?></h1>
      <p class="text-body-secondary small"><?= e(t('login_sub')) ?></p>
    </div>
    <?php if ($err): ?><div class="alert alert-danger py-2"><i class="bi bi-x-octagon-fill"></i> <?= e(t($err)) ?></div><?php endif; ?>
    <form method="post" class="needs-validation" novalidate>
      <?= csrf_field() ?>
      <div class="mb-3"><label class="form-label" for="usuario"><?= e(t('f_usuario')) ?></label>
        <input class="form-control" id="usuario" name="usuario" maxlength="30" required autofocus autocomplete="username">
        <div class="invalid-feedback"><?= e(t('v_required')) ?></div></div>
      <div class="mb-3"><label class="form-label" for="password"><?= e(t('f_password')) ?></label>
        <input type="password" class="form-control" id="password" name="password" required autocomplete="current-password">
        <div class="invalid-feedback"><?= e(t('v_required')) ?></div></div>
      <button class="btn btn-accent w-100"><i class="bi bi-box-arrow-in-right"></i> <?= e(t('btn_login')) ?></button>
    </form>
  </div>
</div>
<?php include __DIR__ . '/../app/views/footer.php'; ?>

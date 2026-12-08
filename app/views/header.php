<?php
$active = $active ?? '';
$authLayout = $authLayout ?? false;
$user = current_user();
$nav = [
    ['sec', 'nav_sec_main'],
    ['home',         'index.php',        'speedometer2',          'nav_dashboard'],
    ['sec', 'nav_sec_manage'],
    ['socios',       'socios.php',       'people-fill',           'nav_members'],
    ['evals',        'evaluaciones.php', 'clipboard2-pulse-fill', 'nav_evals'],
    ['entrenadores', 'entrenadores.php', 'award-fill',            'nav_trainers'],
    ['reporte',      'reporte.php',      'table',                 'nav_report'],
];
if (can('usuarios')) { $nav[] = ['sec', 'nav_sec_admin']; $nav[] = ['usuarios', 'usuarios.php', 'shield-lock-fill', 'nav_users']; }
$nav[] = ['sec', 'nav_about'];
$nav[] = ['acerca', 'acerca.php', 'info-circle-fill', 'nav_about'];
?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>" data-bs-theme="light" data-palette="fuego">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle ?? '') ?> · <?= e(t('app_name')) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
  <script>try{var p=localStorage.getItem('palette')||'fuego';var r=document.documentElement;r.setAttribute('data-palette',p);r.setAttribute('data-bs-theme',p==='noche'?'dark':'light');if(localStorage.getItem('sidebar')==='collapsed')r.classList.add('sidebar-collapsed')}catch(e){}</script>
</head>
<body class="<?= $authLayout ? 'auth-body' : '' ?>">
<?php if ($authLayout): ?>
  <div class="auth-controls d-flex gap-2" data-bs-theme="dark"><?php include __DIR__ . '/controls.php'; ?></div>
  <main class="auth-wrap"><?= render_flash() ?>
<?php else: ?>
<header class="topbar fixed-top d-flex align-items-center px-3 gap-2" data-bs-theme="dark">
  <button id="sidebarToggle" class="btn btn-sm btn-outline-light" type="button" aria-label="<?= e(t('toggle_menu')) ?>" title="<?= e(t('toggle_menu')) ?>"><i class="bi bi-list fs-5"></i></button>
  <a class="brand d-flex align-items-center gap-2 text-white text-decoration-none" href="index.php"><?= logo_svg(30) ?><span class="fw-bold"><?= e(t('app_name')) ?></span></a>
  <div class="ms-auto d-flex align-items-center gap-2">
    <?php include __DIR__ . '/controls.php'; ?>
    <div class="dropdown">
      <button class="btn btn-sm btn-accent dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-person-circle"></i> <span class="d-none d-md-inline"><?= e($user['nombre'] ?? '') ?></span></button>
      <div class="dropdown-menu dropdown-menu-end p-3" style="min-width:220px">
        <div class="fw-semibold"><?= e($user['nombre'] ?? '') ?></div>
        <div class="small text-body-secondary">@<?= e($user['usuario'] ?? '') ?></div>
        <span class="badge text-bg-warning mt-1"><?= e(t('role_' . ($user['rol'] ?? 'operador'))) ?></span>
        <hr class="my-2">
        <form method="post" action="logout.php"><?= csrf_field() ?>
          <button class="btn btn-outline-danger btn-sm w-100"><i class="bi bi-box-arrow-right"></i> <?= e(t('logout')) ?></button></form>
      </div>
    </div>
  </div>
</header>
<aside id="sidebar" class="sidebar" aria-label="menu">
  <nav class="nav flex-column">
    <?php foreach ($nav as $n): ?>
      <?php if ($n[0] === 'sec'): ?><div class="side-section"><?= e(t($n[1])) ?></div>
      <?php else: [$k, $href, $icon, $label] = $n; ?>
        <a class="side-link <?= $active === $k ? 'active' : '' ?>" href="<?= $href ?>"><i class="bi bi-<?= $icon ?>"></i> <span><?= e(t($label)) ?></span></a>
      <?php endif; ?>
    <?php endforeach; ?>
  </nav>
</aside>
<div id="backdrop" class="sidebar-backdrop"></div>
<div class="content">
<main class="container-fluid py-4 px-3 px-lg-4">
<?= render_flash() ?>
<?php endif; ?>

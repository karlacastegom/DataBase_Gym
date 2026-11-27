<?php
$active = $active ?? '';
$self   = $_SERVER['REQUEST_URI'] ?? 'index.php';
$nav = [
    'home'    => ['index.php',        'house-door-fill',  'nav_home'],
    'socios'  => ['socios.php',       'people-fill',      'nav_members'],
    'evals'   => ['evaluaciones.php', 'clipboard2-pulse-fill', 'nav_evals'],
    'reporte' => ['reporte.php',      'table',            'nav_report'],
];
?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle ?? '') ?> · <?= e(t('app_name')) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
  <script>try{document.documentElement.setAttribute('data-bs-theme',localStorage.getItem('theme')||'light')}catch(e){}</script>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark app-navbar sticky-top" data-bs-theme="dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-lightning-charge-fill text-accent"></i> <?= e(t('app_name')) ?></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto">
        <?php foreach ($nav as $k => [$href, $icon, $label]): ?>
          <li class="nav-item"><a class="nav-link <?= $active === $k ? 'active' : '' ?>" href="<?= $href ?>"><i class="bi bi-<?= $icon ?>"></i> <?= e(t($label)) ?></a></li>
        <?php endforeach; ?>
      </ul>
      <div class="d-flex align-items-center gap-2">
        <div class="dropdown">
          <button class="btn btn-outline-light btn-sm dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-translate"></i> <?= strtoupper(e($lang)) ?></button>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item <?= $lang === 'es' ? 'active' : '' ?>" href="idioma.php?l=es&back=<?= urlencode($self) ?>">Español</a></li>
            <li><a class="dropdown-item <?= $lang === 'en' ? 'active' : '' ?>" href="idioma.php?l=en&back=<?= urlencode($self) ?>">English</a></li>
          </ul>
        </div>
        <button id="themeToggle" class="btn btn-outline-light btn-sm" type="button" title="<?= e(t('theme_toggle')) ?>" aria-label="<?= e(t('theme_toggle')) ?>"><i id="themeIcon" class="bi bi-moon-stars-fill"></i></button>
      </div>
    </div>
  </div>
</nav>
<main class="container py-4">
<?= render_flash() ?>

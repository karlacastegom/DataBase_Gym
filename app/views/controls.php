<?php /* Selectores de idioma y apariencia (se usan en el panel y en el login) */
$self = $_SERVER['REQUEST_URI'] ?? 'index.php';
$pals = ['fuego' => 'sun-fill', 'oceano' => 'water', 'noche' => 'moon-stars-fill'];
?>
<div class="dropdown">
  <button class="btn btn-outline-light btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-label="<?= e(t('lang_label')) ?>"><i class="bi bi-translate"></i> <?= strtoupper(e($lang)) ?></button>
  <ul class="dropdown-menu dropdown-menu-end">
    <li><a class="dropdown-item <?= $lang === 'es' ? 'active' : '' ?>" href="idioma.php?l=es&back=<?= urlencode($self) ?>">Español</a></li>
    <li><a class="dropdown-item <?= $lang === 'en' ? 'active' : '' ?>" href="idioma.php?l=en&back=<?= urlencode($self) ?>">English</a></li>
  </ul>
</div>
<div class="dropdown">
  <button class="btn btn-outline-light btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-label="<?= e(t('palette_label')) ?>"><i class="bi bi-palette-fill"></i> <span class="d-none d-md-inline"><?= e(t('palette_label')) ?></span></button>
  <ul class="dropdown-menu dropdown-menu-end">
    <?php foreach ($pals as $k => $icon): ?>
      <li><button type="button" class="dropdown-item palette-opt" data-palette="<?= $k ?>"><i class="bi bi-<?= $icon ?>"></i> <?= e(t('pal_' . $k)) ?></button></li>
    <?php endforeach; ?>
  </ul>
</div>

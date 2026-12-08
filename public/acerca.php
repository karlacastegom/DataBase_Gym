<?php
require __DIR__ . '/../app/bootstrap.php';
require_perm('ver');
$foto = file_exists(__DIR__ . '/assets/img/foto.jpg') ? 'assets/img/foto.jpg' : 'assets/img/foto-placeholder.svg';
$sysId = 'CRUD2-2026B-karlacastegom';   // ← identificador: CRUD2-2026B-<tu usuario de GitHub>
$pageTitle = t('about_title'); $active = 'acerca';
include __DIR__ . '/../app/views/header.php';

$posts = [
    ['person-heart',   'about_me',        'ab_intro'],
    ['stars',          'ab_interests_lbl','ab_interests'],
    ['rocket-takeoff', 'ab_aspir_lbl',    'ab_aspirations'],
    ['mortarboard',    'ab_learned_lbl',  'ab_learned'],
    ['briefcase',      'ab_import_lbl',   'ab_importance'],
];
?>
<section class="blog-hero p-4 p-md-5 mb-4">
  <div class="row align-items-center g-4">
    <div class="col-md-auto text-center"><img class="blog-photo" src="<?= e($foto) ?>" alt="<?= e(t('ab_fullname')) ?>"></div>
    <div class="col-md">
      <p class="text-uppercase small mb-1 opacity-75"><?= e(t('about_title')) ?></p>
      <h1 class="display-6 fw-bold mb-1"><?= e(t('ab_fullname')) ?></h1>
      <p class="mb-2"><i class="bi bi-mortarboard-fill"></i> <?= e(t('ab_career')) ?></p>
      <p class="mb-0 opacity-90"><?= nl2br(e(t('ab_intro'))) ?></p>
    </div>
  </div>
</section>

<div class="row g-3 mb-4">
  <?php foreach (array_slice($posts, 1) as [$icon, $title, $body]): ?>
  <div class="col-md-6"><article class="card post-card h-100"><div class="card-body">
    <h2><i class="bi bi-<?= $icon ?>"></i> <?= e(t($title)) ?></h2>
    <p class="mb-0"><?= nl2br(e(t($body))) ?></p></div></article></div>
  <?php endforeach; ?>
  <div class="col-md-6"><article class="card post-card h-100"><div class="card-body">
    <h2><i class="bi bi-journal-bookmark-fill"></i> <?= e(t('ab_subject_lbl')) ?></h2>
    <p class="fw-semibold mb-0"><?= e(t('ab_subject')) ?></p></div></article></div>
</div>

<article class="card post-card reflection mb-4"><div class="card-body p-4">
  <h2><i class="bi bi-chat-quote-fill"></i> <?= e(t('ab_reflection_lbl')) ?></h2>
  <p class="mb-0"><?= nl2br(e(t('ab_reflection'))) ?></p>
</div></article>

<article class="card post-card"><div class="card-body p-4">
  <div class="d-flex align-items-center gap-3 mb-3"><span class="text-body"><?= logo_svg(48) ?></span>
    <div><h2 class="mb-0"><?= e(t('about_sys')) ?> · <?= e(t('app_name')) ?></h2>
    <span class="badge text-bg-warning"><?= e(t('about_version')) ?> <?= e(APP_VERSION) ?></span></div></div>
  <p><?= e(t('ab_sys_desc')) ?></p>
  <dl class="row mb-3">
    <dt class="col-sm-3 detail-label"><?= e(t('about_dev')) ?></dt><dd class="col-sm-9"><?= e(t('ab_fullname')) ?></dd>
    <dt class="col-sm-3 detail-label"><?= e(t('about_ai')) ?></dt><dd class="col-sm-9"><?= e(t('ab_ai_tools')) ?></dd>
    <dt class="col-sm-3 detail-label"><?= e(t('about_version')) ?></dt><dd class="col-sm-9"><?= e(APP_VERSION) ?></dd>
    <dt class="col-sm-3 detail-label"><?= e(t('about_id')) ?></dt><dd class="col-sm-9"><code><?= e($sysId) ?></code></dd>
  </dl>
  <blockquote class="declaration mb-0">“<?= e(t('ab_declaration')) ?>”</blockquote>
</div></article>
<?php include __DIR__ . '/../app/views/footer.php'; ?>

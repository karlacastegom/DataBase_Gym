</main>
<footer class="text-center text-body-secondary small py-4 border-top"><?= e(t('footer')) ?></footer>

<!-- Modal de confirmación de eliminación (reutilizable) -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" method="post" action="">
      <?= csrf_field() ?>
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-exclamation-triangle-fill text-danger"></i> <?= e(t('confirm_title')) ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body modal-msg"></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?= e(t('btn_cancel')) ?></button>
        <button type="submit" class="btn btn-danger"><i class="bi bi-trash3-fill"></i> <?= e(t('confirm_ok')) ?></button>
      </div>
    </form>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>

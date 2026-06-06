<?php $flash = getFlash(); ?>
<?php if ($flash): ?>
<div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : 'success' ?> alert-dismissible fade show mx-3 mt-2">
  <button type="button" class="close" data-dismiss="alert">&times;</button>
  <?= sanitize($flash['message']) ?>
</div>
<?php endif; ?>
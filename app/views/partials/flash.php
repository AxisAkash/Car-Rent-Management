<?php if ($msg = Session::pullFlash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
<?php if ($msg = Session::pullFlash('error')): ?><div class="alert alert-error"><?= e($msg) ?></div><?php endif; ?>

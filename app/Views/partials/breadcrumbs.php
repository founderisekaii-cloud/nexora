<?php

use Nexora\Core\View;

if (empty($breadcrumbs) || !is_array($breadcrumbs)) {
    return;
}
?>
<nav class="breadcrumbs" aria-label="Breadcrumb">
  <?php foreach ($breadcrumbs as $idx => $crumb): ?>
    <?php if ($idx > 0): ?><span aria-hidden="true">/</span><?php endif; ?>
    <?php if ($idx < count($breadcrumbs) - 1): ?>
      <a href="<?= View::e($crumb['url']) ?>"><?= View::e($crumb['label']) ?></a>
    <?php else: ?>
      <span aria-current="page" style="color:#06B6D4;font-weight:600;"><?= View::e($crumb['label']) ?></span>
    <?php endif; ?>
  <?php endforeach; ?>
</nav>

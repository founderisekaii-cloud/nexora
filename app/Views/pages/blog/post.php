<?php
use Nexora\Core\View;
?>
<section class="page-hero">
  <div class="container" style="max-width:900px;">
    <?= View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs ?? []]) ?>
    <span class="badge"><?= View::e($post['category_name'] ?? 'Engineering') ?></span>
    <h1 style="margin-top:0.85rem;"><?= View::e($post['title']) ?></h1>
    <p style="font-size:0.9rem;color:#CBD5E1;">
      Published <?= View::e(substr((string) ($post['published_at'] ?? $post['created_at']), 0, 10)) ?> &bull;
      <?= (int) $post['reading_time_minutes'] ?> min read
      <?php if (!empty($post['author_name'])): ?> &bull; By <?= View::e($post['author_name']) ?><?php endif; ?>
    </p>
  </div>
</section>

<article class="section">
  <div class="container" style="max-width:860px;">
    <p class="lead-text" style="font-weight:600;margin-bottom:2rem;"><?= View::e($post['excerpt']) ?></p>
    <div style="line-height:1.8;color:var(--text-secondary);">
      <?= $post['content_html'] ?>
    </div>
    <?php if (!empty($post['tags'])): ?>
      <div style="display:flex;flex-wrap:wrap;gap:0.5rem;margin-top:2.25rem;padding-top:1.5rem;border-top:1px solid var(--border-subtle);">
        <?php foreach ($post['tags'] as $tag): ?>
          <span class="tech-pill">#<?= View::e($tag) ?></span>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</article>

<?= View::partial('partials/cta-banner') ?>

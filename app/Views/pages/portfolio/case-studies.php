<?php
use Nexora\Core\View;
?>
<section class="page-hero">
  <div class="container">
    <?= View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs ?? []]) ?>
    <h1>Case Studies &amp; Engineering Blueprints</h1>
    <p class="lead-text">Architectural problem-solving, solution design, and deliverables across software, AI, and cloud engagements.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid-3">
      <?php foreach ($items as $item): ?>
        <article class="card">
          <span class="badge"><?= View::e($item['industry']) ?></span>
          <h3 style="margin-top:0.8rem;"><?= View::e($item['title']) ?></h3>
          <p style="font-size:0.9rem;color:var(--text-secondary);flex:1;"><?= View::e($item['summary']) ?></p>
          <a href="/case-studies/<?= View::e($item['slug']) ?>" class="btn btn-primary btn-sm">Read Full Breakdown</a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php
use Nexora\Core\View;
?>
<section class="page-hero">
  <div class="container">
    <?= View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs ?? []]) ?>
    <h1>Portfolio &amp; Solution Blueprints</h1>
    <p class="lead-text">Explore Nexora's architectural capabilities across enterprise web systems, AI assistants, and cloud infrastructure.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid-3">
      <?php foreach ($items as $item): ?>
        <article class="card">
          <span class="badge"><?= View::e($item['industry']) ?></span>
          <h3 style="margin-top:0.8rem;"><?= View::e($item['title']) ?></h3>
          <p style="font-size:0.82rem;color:var(--text-muted);margin:0 0 0.65rem;"><?= View::e($item['client_label']) ?></p>
          <p style="font-size:0.9rem;color:var(--text-secondary);flex:1;"><?= View::e($item['summary']) ?></p>
          <div style="display:flex;flex-wrap:wrap;gap:0.35rem;margin-bottom:1rem;">
            <?php foreach (array_slice($item['tech_stack'] ?? [], 0, 4) as $tech): ?>
              <span class="tech-pill" style="font-size:0.75rem;padding:0.25rem 0.6rem;"><?= View::e($tech) ?></span>
            <?php endforeach; ?>
          </div>
          <a href="/case-studies/<?= View::e($item['slug']) ?>" class="btn btn-outline btn-sm">Inspect Architecture &rarr;</a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

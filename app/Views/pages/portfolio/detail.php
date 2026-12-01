<?php
use Nexora\Core\View;
?>
<section class="page-hero">
  <div class="container">
    <?= View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs ?? []]) ?>
    <span class="badge"><?= View::e($item['industry']) ?></span>
    <h1 style="margin-top:0.8rem;"><?= View::e($item['title']) ?></h1>
    <p class="lead-text"><?= View::e($item['summary']) ?></p>
  </div>
</section>

<section class="section">
  <div class="container grid-2" style="align-items:start;">
    <div>
      <p style="font-size:0.88rem;color:var(--text-muted);"><strong>Context Label:</strong> <?= View::e($item['client_label']) ?></p>
      <?php if (!empty($item['challenge_html'])): ?>
        <h2>The Challenge</h2>
        <div><?= $item['challenge_html'] ?></div>
      <?php endif; ?>
      <?php if (!empty($item['solution_html'])): ?>
        <h2 style="margin-top:1.75rem;">Engineered Solution</h2>
        <div><?= $item['solution_html'] ?></div>
      <?php endif; ?>
      <?php if (!empty($item['impact_html'])): ?>
        <h2 style="margin-top:1.75rem;">Outcome &amp; Notes</h2>
        <div><?= $item['impact_html'] ?></div>
      <?php endif; ?>
    </div>

    <div class="card">
      <h3>Architecture Stack</h3>
      <div style="display:flex;flex-wrap:wrap;gap:0.5rem;margin-bottom:1.5rem;">
        <?php foreach ($item['tech_stack'] ?? [] as $t): ?>
          <span class="tech-pill"><?= View::e($t) ?></span>
        <?php endforeach; ?>
      </div>
      <?php if (!empty($item['deliverables'])): ?>
        <h3>Key Deliverables</h3>
        <ul>
          <?php foreach ($item['deliverables'] as $d): ?>
            <li><?= View::e($d) ?></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
      <a href="/contact-us" class="btn btn-primary" data-open-modal="project-modal">Discuss a Similar Architecture</a>
    </div>
  </div>
</section>

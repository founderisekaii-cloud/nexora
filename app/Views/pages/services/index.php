<?php
use Nexora\Core\View;
?>
<section class="page-hero">
  <div class="container">
    <?= View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs ?? []]) ?>
    <h1>IT Solutions &amp; Consulting Services</h1>
    <p class="lead-text">Full-lifecycle software engineering, AI automation, Cloud &amp; DevOps, cybersecurity, QA testing, IT infrastructure AMC, and strategic consulting.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <span class="eyebrow">Division 01</span>
    <h2 style="margin-top:0.75rem;">Nexora IT Solutions</h2>
    <p class="lead-text" style="margin-bottom:2rem;">Custom engineering, automation, and managed support tailored for startups, SMEs, and enterprise operations.</p>
    <div class="grid-3">
      <?php foreach ($itServices as $svc): ?>
        <article class="card">
          <h3><?= View::e($svc['title']) ?></h3>
          <p style="font-size:0.9rem;color:var(--text-secondary);flex:1;"><?= View::e($svc['subtitle']) ?></p>
          <a href="/services/<?= View::e($svc['slug']) ?>" class="btn btn-outline btn-sm">Explore Service &rarr;</a>
        </article>
      <?php endforeach; ?>
    </div>

    <div style="margin-top:4rem;">
      <span class="eyebrow">Division 02</span>
      <h2 style="margin-top:0.75rem;">Nexora Consulting</h2>
      <p class="lead-text" style="margin-bottom:2rem;">Vendor-neutral technology strategy, architecture advisory, and business process automation.</p>
      <div class="grid-2">
        <?php foreach ($consultingServices as $svc): ?>
          <article class="card">
            <h3><?= View::e($svc['title']) ?></h3>
            <p style="font-size:0.9rem;color:var(--text-secondary);flex:1;"><?= View::e($svc['hero_summary']) ?></p>
            <a href="/services/<?= View::e($svc['slug']) ?>" class="btn btn-outline btn-sm">Explore Advisory &rarr;</a>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<?= View::partial('partials/cta-banner') ?>

<?php
use Nexora\Core\View;
?>
<section class="page-hero">
  <div class="container">
    <?= View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs ?? []]) ?>
    <h1>Nexora Academy Courses</h1>
    <p class="lead-text">Hands-on programming, full-stack, AI/ML, data science, cloud, DevOps, and QA automation programs available in classroom, live online, and hybrid formats.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div style="display:flex;flex-wrap:wrap;gap:0.5rem;margin-bottom:2rem;">
      <a href="/academy/courses" class="btn btn-sm <?= $activeCategory === '' ? 'btn-primary' : 'btn-outline' ?>">All Tracks</a>
      <?php foreach ($categories as $cat): ?>
        <a href="/academy/courses?category=<?= urlencode($cat) ?>"
           class="btn btn-sm <?= $activeCategory === $cat ? 'btn-primary' : 'btn-outline' ?>"><?= View::e($cat) ?></a>
      <?php endforeach; ?>
    </div>

    <div class="grid-3">
      <?php foreach ($courses as $c): ?>
        <article class="card">
          <div style="display:flex;justify-content:space-between;gap:0.5rem;">
            <span class="badge"><?= View::e($c['level']) ?></span>
            <span style="font-size:0.82rem;color:var(--text-muted);font-weight:600;"><?= View::e($c['duration']) ?></span>
          </div>
          <h3 style="margin-top:0.85rem;"><?= View::e($c['title']) ?></h3>
          <p style="font-size:0.9rem;color:var(--text-secondary);flex:1;"><?= View::e($c['summary']) ?></p>
          <p style="font-size:0.82rem;color:var(--text-muted);margin:0 0 1rem;"><strong>Mode:</strong> <?= View::e($c['delivery_mode']) ?></p>
          <a href="/academy/courses/<?= View::e($c['slug']) ?>" class="btn btn-primary btn-sm">Syllabus &amp; Enquire</a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

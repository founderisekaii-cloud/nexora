<?php
use Nexora\Core\View;
?>
<section class="page-hero">
  <div class="container">
    <?= View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs ?? []]) ?>
    <h1>Nexora Engineering &amp; Insights Blog</h1>
    <p class="lead-text">Technical guidance on software architecture, applied AI, cloud security, and technology career growth.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:1rem;margin-bottom:2rem;align-items:center;">
      <div style="display:flex;flex-wrap:wrap;gap:0.5rem;">
        <a href="/blog" class="btn btn-sm <?= $activeCategory === '' ? 'btn-primary' : 'btn-outline' ?>">All Topics</a>
        <?php foreach ($categories as $cat): ?>
          <a href="/blog?category=<?= urlencode((string) $cat['slug']) ?>"
             class="btn btn-sm <?= $activeCategory === $cat['slug'] ? 'btn-primary' : 'btn-outline' ?>"><?= View::e($cat['name']) ?></a>
        <?php endforeach; ?>
      </div>
      <form method="GET" action="/blog" style="display:flex;gap:0.5rem;">
        <label for="blog-search" style="position:absolute;left:-9999px;">Search articles</label>
        <input id="blog-search" class="form-control" type="search" name="q" value="<?= View::e($searchQuery) ?>" placeholder="Search articles...">
        <button type="submit" class="btn btn-outline btn-sm">Search</button>
      </form>
    </div>

    <?php if (empty($posts)): ?>
      <div class="card"><p style="margin:0;">No published articles matched your filter.</p></div>
    <?php else: ?>
      <div class="grid-3">
        <?php foreach ($posts as $p): ?>
          <article class="card">
            <div style="display:flex;justify-content:space-between;gap:0.5rem;font-size:0.8rem;color:var(--text-muted);">
              <span class="badge"><?= View::e($p['category_name'] ?? 'Insights') ?></span>
              <span><?= (int) $p['reading_time_minutes'] ?> min read</span>
            </div>
            <h3 style="margin-top:0.8rem;"><?= View::e($p['title']) ?></h3>
            <p style="font-size:0.9rem;color:var(--text-secondary);flex:1;"><?= View::e($p['excerpt']) ?></p>
            <a href="/blog/<?= View::e($p['slug']) ?>" style="font-weight:700;font-size:0.88rem;">Read Article &rarr;</a>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php if (($pagination['total_pages'] ?? 1) > 1): ?>
      <div style="display:flex;gap:0.5rem;justify-content:center;margin-top:2.5rem;">
        <?php for ($pg = 1; $pg <= $pagination['total_pages']; $pg++): ?>
          <a href="/blog?page=<?= $pg ?>&category=<?= urlencode($activeCategory) ?>&q=<?= urlencode($searchQuery) ?>"
             class="btn btn-sm <?= $pg === $pagination['page'] ? 'btn-primary' : 'btn-outline' ?>"><?= $pg ?></a>
        <?php endfor; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

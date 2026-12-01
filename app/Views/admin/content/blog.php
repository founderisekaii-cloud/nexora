<?php use Nexora\Core\View; ?>
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
  <h1 style="margin:0;">Blog Articles</h1>
  <?php if (\Nexora\Core\Auth::can('content.manage')): ?>
    <a href="/admin/content/blog/new" class="adm-btn">+ New Article</a>
  <?php endif; ?>
</div>
<div class="adm-card">
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead><tr><th>Title</th><th>Category</th><th>Status</th><th>Published</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($posts as $p): ?>
          <tr>
            <td><strong><?= View::e($p['title']) ?></strong><br><small>/blog/<?= View::e($p['slug']) ?></small></td>
            <td><?= View::e($p['category_name'] ?? '-') ?></td>
            <td><span class="adm-badge"><?= View::e($p['status']) ?></span></td>
            <td><?= View::e((string) ($p['published_at'] ?? '-')) ?></td>
            <td><a href="/admin/content/blog/<?= (int) $p['id'] ?>/edit" class="adm-btn adm-btn-secondary adm-btn-sm">Edit</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

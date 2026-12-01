<?php use Nexora\Core\View; ?>
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
  <h1 style="margin:0;">Portfolio &amp; Case Studies</h1>
  <?php if (\Nexora\Core\Auth::can('content.manage')): ?>
    <a href="/admin/content/portfolio/new" class="adm-btn">+ Add Project</a>
  <?php endif; ?>
</div>
<div class="adm-card">
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead><tr><th>Title</th><th>Division</th><th>Industry</th><th>Status</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($items as $it): ?>
          <tr>
            <td><strong><?= View::e($it['title']) ?></strong><br><small>/case-studies/<?= View::e($it['slug']) ?></small></td>
            <td><?= View::e($it['division']) ?></td>
            <td><?= View::e($it['industry']) ?></td>
            <td><span class="adm-badge"><?= View::e($it['status']) ?></span></td>
            <td><a href="/admin/content/portfolio/<?= (int) $it['id'] ?>/edit" class="adm-btn adm-btn-secondary adm-btn-sm">Edit</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

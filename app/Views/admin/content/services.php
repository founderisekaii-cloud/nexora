<?php use Nexora\Core\View; ?>
<h1 style="margin-top:0;">Service Landing Pages</h1>
<div class="adm-card">
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead><tr><th>Title</th><th>Division</th><th>URL</th><th>Status</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($services as $s): ?>
          <tr>
            <td><strong><?= View::e($s['title']) ?></strong></td>
            <td><?= View::e($s['division']) ?></td>
            <td><a href="/services/<?= View::e($s['slug']) ?>" target="_blank">/services/<?= View::e($s['slug']) ?></a></td>
            <td><span class="adm-badge"><?= View::e($s['status']) ?></span></td>
            <td><a href="/admin/content/services/<?= (int) $s['id'] ?>/edit" class="adm-btn adm-btn-secondary adm-btn-sm">Edit</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

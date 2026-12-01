<?php
use Nexora\Core\Csrf;
use Nexora\Core\View;
?>
<h1 style="margin-top:0;">Database Backups</h1>
<div class="adm-card">
  <p>Generate an immediate SQL snapshot stored outside <code>public_html</code> in <code>storage/backups/</code>.</p>
  <form action="/admin/backups/create" method="POST">
    <?= Csrf::inputField() ?>
    <button type="submit" class="adm-btn">Create SQL Backup Now</button>
  </form>
</div>

<div class="adm-card">
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead><tr><th>Backup Filename</th><th>Size</th><th>Created</th></tr></thead>
      <tbody>
        <?php foreach ($backups as $b): ?>
          <tr>
            <td><code><?= View::e($b['name']) ?></code></td>
            <td><?= round(((int) $b['size']) / 1024, 1) ?> KB</td>
            <td><?= View::e($b['created_at']) ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($backups)): ?><tr><td colspan="3">No backups generated yet.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

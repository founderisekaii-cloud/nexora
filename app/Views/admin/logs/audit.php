<?php use Nexora\Core\View; ?>
<h1 style="margin-top:0;">Security Audit Logs</h1>
<div class="adm-card">
  <form method="GET" action="/admin/logs/audit" style="display:flex;gap:0.75rem;">
    <input class="adm-input" type="search" name="q" value="<?= View::e($searchQuery) ?>" placeholder="Search action, entity, or user email...">
    <button type="submit" class="adm-btn">Search</button>
  </form>
</div>
<div class="adm-card">
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead><tr><th>Timestamp</th><th>Actor</th><th>Action</th><th>Entity</th><th>IP Address</th><th>Details</th></tr></thead>
      <tbody>
        <?php foreach ($logs as $l): ?>
          <tr>
            <td><?= View::e($l['created_at']) ?></td>
            <td><?= View::e($l['user_email'] ?? 'System') ?></td>
            <td><code><?= View::e($l['action']) ?></code></td>
            <td><?= View::e($l['entity_type']) ?> <?= $l['entity_id'] ? '#' . View::e($l['entity_id']) : '' ?></td>
            <td><?= View::e($l['ip_address'] ?? '') ?></td>
            <td><small><?= View::e((string) ($l['details_json'] ?? '')) ?></small></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

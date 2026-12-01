<?php use Nexora\Core\View; ?>
<h1 style="margin-top:0;">Outbound Email Delivery Logs</h1>
<div class="adm-card">
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead><tr><th>Created</th><th>Recipient</th><th>Subject</th><th>Status</th><th>Error</th></tr></thead>
      <tbody>
        <?php foreach ($logs as $l): ?>
          <tr>
            <td><?= View::e($l['created_at']) ?></td>
            <td><?= View::e($l['recipient_email']) ?></td>
            <td><?= View::e($l['subject']) ?></td>
            <td><span class="adm-badge"><?= View::e($l['status']) ?></span></td>
            <td><small><?= View::e((string) ($l['error_message'] ?? '-')) ?></small></td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($logs)): ?><tr><td colspan="5">No email delivery attempts logged yet.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php use Nexora\Core\View; ?>
<h1 style="margin-top:0;">Dashboard Overview</h1>
<div class="adm-stats">
  <div class="adm-card" style="margin:0;">
    <div class="adm-stat-val"><?= (int) ($counts['total_leads'] ?? 0) ?></div>
    <div class="adm-stat-label">Total Leads &amp; Enquiries (<?= (int) ($counts['new_leads'] ?? 0) ?> New)</div>
  </div>
  <div class="adm-card" style="margin:0;">
    <div class="adm-stat-val"><?= (int) ($counts['quote_requests'] ?? 0) ?></div>
    <div class="adm-stat-label">Quote Requests</div>
  </div>
  <div class="adm-card" style="margin:0;">
    <div class="adm-stat-val"><?= (int) ($counts['course_enquiries'] ?? 0) ?></div>
    <div class="adm-stat-label">Academy Enquiries</div>
  </div>
  <div class="adm-card" style="margin:0;">
    <div class="adm-stat-val"><?= (int) (($counts['job_applications'] ?? 0) + ($counts['internship_applications'] ?? 0)) ?></div>
    <div class="adm-stat-label">Job &amp; Internship Applications</div>
  </div>
</div>

<div class="adm-card">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
    <h2 style="margin:0;font-size:1.1rem;">Recent Leads</h2>
    <?php if (\Nexora\Core\Auth::can('leads.view')): ?>
      <a href="/admin/leads" class="adm-btn adm-btn-secondary adm-btn-sm">View All Leads</a>
    <?php endif; ?>
  </div>
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead><tr><th>Ref</th><th>Type</th><th>Name</th><th>Email</th><th>Status</th><th>Date</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($recentLeads as $l): ?>
          <tr>
            <td><code><?= View::e($l['reference_code']) ?></code></td>
            <td><?= View::e($l['lead_type']) ?></td>
            <td><?= View::e($l['full_name']) ?></td>
            <td><?= View::e($l['email']) ?></td>
            <td><span class="adm-badge"><?= View::e($l['status']) ?></span></td>
            <td><?= View::e(substr((string) $l['created_at'], 0, 16)) ?></td>
            <td><a href="/admin/leads/<?= (int) $l['id'] ?>">Open</a></td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($recentLeads)): ?>
          <tr><td colspan="7">No enquiries recorded yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="adm-card">
  <h2 style="margin:0 0 1rem;font-size:1.1rem;">Recent Activity Audit Trail</h2>
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead><tr><th>Time</th><th>User</th><th>Action</th><th>Entity</th><th>IP</th></tr></thead>
      <tbody>
        <?php foreach ($recentLogs as $log): ?>
          <tr>
            <td><?= View::e((string) $log['created_at']) ?></td>
            <td><?= View::e($log['user_email'] ?? 'System') ?></td>
            <td><code><?= View::e($log['action']) ?></code></td>
            <td><?= View::e($log['entity_type']) ?> <?= $log['entity_id'] ? '#' . View::e($log['entity_id']) : '' ?></td>
            <td><?= View::e($log['ip_address'] ?? '') ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

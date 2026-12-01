<?php use Nexora\Core\View; ?>
<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;margin-bottom:1rem;">
  <h1 style="margin:0;">Leads &amp; Enquiries</h1>
  <?php if (\Nexora\Core\Auth::can('leads.export')): ?>
    <a href="/admin/leads/export?type=<?= urlencode($filterType) ?>&status=<?= urlencode($filterStatus) ?>" class="adm-btn adm-btn-secondary">Export CSV</a>
  <?php endif; ?>
</div>

<div class="adm-card">
  <form method="GET" action="/admin/leads" style="display:flex;flex-wrap:wrap;gap:0.75rem;align-items:end;">
    <div>
      <label style="font-size:0.8rem;font-weight:600;display:block;">Type</label>
      <select name="type" class="adm-select">
        <option value="">All Types</option>
        <?php foreach (['project_enquiry', 'contact_enquiry', 'quote_request', 'consultation_booking', 'course_enquiry', 'employer_enquiry'] as $t): ?>
          <option value="<?= $t ?>" <?= $filterType === $t ? 'selected' : '' ?>><?= View::e($t) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label style="font-size:0.8rem;font-weight:600;display:block;">Status</label>
      <select name="status" class="adm-select">
        <option value="">All Statuses</option>
        <?php foreach (['new', 'in_review', 'contacted', 'qualified', 'proposal_sent', 'won', 'closed', 'spam'] as $s): ?>
          <option value="<?= $s ?>" <?= $filterStatus === $s ? 'selected' : '' ?>><?= View::e($s) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div style="flex:1;min-width:200px;">
      <label style="font-size:0.8rem;font-weight:600;display:block;">Search</label>
      <input type="search" name="q" value="<?= View::e($searchQuery) ?>" placeholder="Reference, name, email, company..." class="adm-input">
    </div>
    <button type="submit" class="adm-btn">Filter</button>
  </form>
</div>

<div class="adm-card">
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead><tr><th>Ref</th><th>Type</th><th>Contact</th><th>Company / Interest</th><th>Status</th><th>Assigned</th><th>Created</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($leads as $l): ?>
          <tr>
            <td><code><?= View::e($l['reference_code']) ?></code></td>
            <td><?= View::e($l['lead_type']) ?></td>
            <td><strong><?= View::e($l['full_name']) ?></strong><br><small><?= View::e($l['email']) ?></small></td>
            <td><?= View::e($l['company'] ?: '-') ?><br><small><?= View::e($l['service_interest'] ?: $l['subject']) ?></small></td>
            <td><span class="adm-badge"><?= View::e($l['status']) ?></span></td>
            <td><?= View::e($l['assigned_name'] ?: 'Unassigned') ?></td>
            <td><?= View::e(substr((string) $l['created_at'], 0, 16)) ?></td>
            <td><a href="/admin/leads/<?= (int) $l['id'] ?>" class="adm-btn adm-btn-secondary adm-btn-sm">Manage</a></td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($leads)): ?><tr><td colspan="8">No matching leads found.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>

  <?php if (($pagination['total_pages'] ?? 1) > 1): ?>
    <div style="display:flex;gap:0.4rem;margin-top:1rem;">
      <?php for ($p = 1; $p <= $pagination['total_pages']; $p++): ?>
        <a href="/admin/leads?page=<?= $p ?>&type=<?= urlencode($filterType) ?>&status=<?= urlencode($filterStatus) ?>&q=<?= urlencode($searchQuery) ?>"
           class="adm-btn adm-btn-sm <?= $p === $pagination['page'] ? '' : 'adm-btn-secondary' ?>"><?= $p ?></a>
      <?php endfor; ?>
    </div>
  <?php endif; ?>
</div>

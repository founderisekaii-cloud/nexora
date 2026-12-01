<?php
use Nexora\Core\Csrf;
use Nexora\Core\View;
?>
<div style="margin-bottom:1rem;">
  <a href="/admin/leads">&larr; Back to Leads</a>
  <h1 style="margin:0.4rem 0 0;">Lead <?= View::e($lead['reference_code']) ?></h1>
</div>

<div style="display:grid;grid-template-columns:1.2fr 0.8fr;gap:1.25rem;align-items:start;">
  <div class="adm-card">
    <h2 style="margin-top:0;font-size:1.1rem;">Submission Details</h2>
    <p><strong>Type:</strong> <?= View::e($lead['lead_type']) ?> &bull; <strong>Division:</strong> <?= View::e($lead['division']) ?></p>
    <p><strong>Name:</strong> <?= View::e($lead['full_name']) ?></p>
    <p><strong>Email:</strong> <?= View::e($lead['email']) ?> &bull; <strong>Phone:</strong> <?= View::e($lead['phone'] ?: '-') ?></p>
    <p><strong>Company:</strong> <?= View::e($lead['company'] ?: '-') ?> &bull; <strong>Region:</strong> <?= View::e($lead['country_region'] ?: '-') ?></p>
    <p><strong>Service Interest:</strong> <?= View::e($lead['service_interest'] ?: '-') ?></p>
    <p><strong>Budget / Timeline:</strong> <?= View::e($lead['budget_range'] ?: '-') ?> / <?= View::e($lead['timeline'] ?: '-') ?></p>
    <hr style="border:0;border-top:1px solid var(--adm-border);margin:1rem 0;">
    <p><strong>Message:</strong></p>
    <div style="background:#F8FAFC;padding:1rem;border-radius:8px;white-space:pre-wrap;"><?= View::e($lead['message']) ?></div>

    <?php if (!empty($lead['extension'])): ?>
      <h3 style="margin-top:1.25rem;">Additional Context</h3>
      <pre style="background:#F8FAFC;padding:0.85rem;border-radius:8px;font-size:0.82rem;overflow:auto;"><?= View::e(json_encode($lead['extension'], JSON_PRETTY_PRINT)) ?></pre>
    <?php endif; ?>
  </div>

  <div class="adm-card">
    <h2 style="margin-top:0;font-size:1.1rem;">Workflow &amp; Encrypted Internal Notes</h2>
    <form action="/admin/leads/<?= (int) $lead['id'] ?>" method="POST">
      <?= Csrf::inputField() ?>
      <div style="margin-bottom:0.9rem;">
        <label style="display:block;font-weight:600;font-size:0.85rem;margin-bottom:0.25rem;">Pipeline Status</label>
        <select name="status" class="adm-select">
          <?php foreach (['new', 'in_review', 'contacted', 'qualified', 'proposal_sent', 'won', 'closed', 'spam'] as $st): ?>
            <option value="<?= $st ?>" <?= $lead['status'] === $st ? 'selected' : '' ?>><?= View::e($st) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div style="margin-bottom:0.9rem;">
        <label style="display:block;font-weight:600;font-size:0.85rem;margin-bottom:0.25rem;">Assign To</label>
        <select name="assigned_to" class="adm-select">
          <option value="">Unassigned</option>
          <?php foreach ($users as $u): ?>
            <option value="<?= (int) $u['id'] ?>" <?= (int) $lead['assigned_to'] === (int) $u['id'] ? 'selected' : '' ?>><?= View::e($u['full_name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div style="margin-bottom:1rem;">
        <label style="display:block;font-weight:600;font-size:0.85rem;margin-bottom:0.25rem;">Internal Notes (Encrypted at rest)</label>
        <textarea name="internal_notes" rows="5" class="adm-textarea"><?= View::e($lead['decrypted_notes'] ?? '') ?></textarea>
      </div>
      <button type="submit" class="adm-btn" style="width:100%;justify-content:center;">Save Updates</button>
    </form>
  </div>
</div>

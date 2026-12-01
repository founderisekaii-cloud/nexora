<?php
use Nexora\Core\Csrf;
use Nexora\Core\View;
$e = $settings['email'] ?? [];
?>
<h1 style="margin-top:0;">Department Email &amp; SMTP Configuration</h1>
<form action="/admin/email-settings/save" method="POST">
  <?= Csrf::inputField() ?>
  <div class="adm-card">
    <h2 style="margin-top:0;font-size:1.05rem;">Departmental Routing Addresses</h2>
    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:0.9rem;">
      <div><label>info@ Address</label><input class="adm-input" type="email" name="info_email" value="<?= View::e($e['info_email'] ?? '') ?>"></div>
      <div><label>sales@ Address</label><input class="adm-input" type="email" name="sales_email" value="<?= View::e($e['sales_email'] ?? '') ?>"></div>
      <div><label>hr@ Address</label><input class="adm-input" type="email" name="hr_email" value="<?= View::e($e['hr_email'] ?? '') ?>"></div>
      <div><label>careers@ Address</label><input class="adm-input" type="email" name="careers_email" value="<?= View::e($e['careers_email'] ?? '') ?>"></div>
      <div><label>training@ Address</label><input class="adm-input" type="email" name="training_email" value="<?= View::e($e['training_email'] ?? '') ?>"></div>
      <div><label>support@ Address</label><input class="adm-input" type="email" name="support_email" value="<?= View::e($e['support_email'] ?? '') ?>"></div>
    </div>
  </div>

  <div class="adm-card">
    <h2 style="margin-top:0;font-size:1.05rem;">SMTP Transport (Password encrypted at rest via AEAD)</h2>
    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:0.9rem;">
      <div><label>SMTP Host</label><input class="adm-input" name="smtp_host" value="<?= View::e($e['smtp_host'] ?? '') ?>" placeholder="mail.yourdomain.com"></div>
      <div><label>SMTP Port</label><input class="adm-input" name="smtp_port" value="<?= View::e($e['smtp_port'] ?? '587') ?>"></div>
      <div>
        <label>Encryption</label>
        <select class="adm-select" name="smtp_encryption">
          <option value="tls" <?= ($e['smtp_encryption'] ?? 'tls') === 'tls' ? 'selected' : '' ?>>STARTTLS (587)</option>
          <option value="ssl" <?= ($e['smtp_encryption'] ?? '') === 'ssl' ? 'selected' : '' ?>>SSL / SMTPS (465)</option>
          <option value="none" <?= ($e['smtp_encryption'] ?? '') === 'none' ? 'selected' : '' ?>>None</option>
        </select>
      </div>
      <div><label>SMTP Username</label><input class="adm-input" name="smtp_username" value="<?= View::e($e['smtp_username'] ?? '') ?>"></div>
      <div><label>SMTP Password</label><input class="adm-input" type="password" name="smtp_password" value="<?= View::e($e['smtp_password'] ?? '') ?>" autocomplete="new-password"></div>
      <div><label>From Display Name</label><input class="adm-input" name="from_name" value="<?= View::e($e['from_name'] ?? 'Nexora Technologies') ?>"></div>
    </div>
  </div>

  <div style="display:flex;gap:0.75rem;flex-wrap:wrap;">
    <button type="submit" class="adm-btn">Save Email Settings</button>
    <button type="submit" name="send_test" value="1" class="adm-btn adm-btn-secondary">Save &amp; Send Test Email</button>
  </div>
</form>

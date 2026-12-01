<?php
use Nexora\Core\Csrf;
use Nexora\Core\View;
$s = $settings;
?>
<h1 style="margin-top:0;">Website &amp; Integration Settings</h1>
<form action="/admin/settings/save" method="POST">
  <?= Csrf::inputField() ?>
  <div class="adm-card">
    <h2 style="margin-top:0;font-size:1.05rem;">Company Identity</h2>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.9rem;">
      <div><label>Legal Name</label><input class="adm-input" name="company__legal_name" value="<?= View::e($s['company']['legal_name'] ?? '') ?>"></div>
      <div><label>Short Name</label><input class="adm-input" name="company__short_name" value="<?= View::e($s['company']['short_name'] ?? '') ?>"></div>
      <div><label>Tagline</label><input class="adm-input" name="company__tagline" value="<?= View::e($s['company']['tagline'] ?? '') ?>"></div>
      <div><label>CIN / Registration</label><input class="adm-input" name="company__cin_placeholder" value="<?= View::e($s['company']['cin_placeholder'] ?? '') ?>"></div>
      <div><label>Registered Address</label><input class="adm-input" name="company__registered_address" value="<?= View::e($s['company']['registered_address'] ?? '') ?>"></div>
      <div><label>Delivery Regions</label><input class="adm-input" name="company__delivery_regions" value="<?= View::e($s['company']['delivery_regions'] ?? '') ?>"></div>
    </div>
  </div>

  <div class="adm-card">
    <h2 style="margin-top:0;font-size:1.05rem;">Contact, WhatsApp &amp; Social</h2>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.9rem;">
      <div><label>Primary Phone</label><input class="adm-input" name="contact__primary_phone" value="<?= View::e($s['contact']['primary_phone'] ?? '') ?>"></div>
      <div><label>WhatsApp Number (digits with country code)</label><input class="adm-input" name="contact__whatsapp_number" value="<?= View::e($s['contact']['whatsapp_number'] ?? '') ?>" placeholder="9198XXXXXXXX"></div>
      <div><label>WhatsApp Pre-filled Message</label><input class="adm-input" name="contact__whatsapp_default_message" value="<?= View::e($s['contact']['whatsapp_default_message'] ?? '') ?>"></div>
      <div><label>Google Business Profile URL</label><input class="adm-input" name="contact__google_business_profile_url" value="<?= View::e($s['contact']['google_business_profile_url'] ?? '') ?>"></div>
      <div><label>LinkedIn URL</label><input class="adm-input" name="social__linkedin_url" value="<?= View::e($s['social']['linkedin_url'] ?? '') ?>"></div>
      <div><label>GitHub URL</label><input class="adm-input" name="social__github_url" value="<?= View::e($s['social']['github_url'] ?? '') ?>"></div>
    </div>
  </div>

  <div class="adm-card">
    <h2 style="margin-top:0;font-size:1.05rem;">Analytics &amp; Verification (Loaded Only After Cookie Consent)</h2>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.9rem;">
      <div><label>GA4 Measurement ID</label><input class="adm-input" name="analytics__ga4_id" value="<?= View::e($s['analytics']['ga4_id'] ?? '') ?>" placeholder="G-XXXXXXXXXX"></div>
      <div><label>Google Tag Manager ID</label><input class="adm-input" name="analytics__gtm_id" value="<?= View::e($s['analytics']['gtm_id'] ?? '') ?>" placeholder="GTM-XXXXXXX"></div>
      <div><label>Google Search Console Verification Code</label><input class="adm-input" name="analytics__gsc_verification" value="<?= View::e($s['analytics']['gsc_verification'] ?? '') ?>"></div>
      <div><label>Microsoft Clarity Project ID</label><input class="adm-input" name="analytics__clarity_id" value="<?= View::e($s['analytics']['clarity_id'] ?? '') ?>"></div>
      <div><label>Meta Pixel ID</label><input class="adm-input" name="analytics__meta_pixel_id" value="<?= View::e($s['analytics']['meta_pixel_id'] ?? '') ?>"></div>
      <div>
        <label>CAPTCHA Provider</label>
        <select class="adm-select" name="security__captcha_provider">
          <?php foreach (['none', 'turnstile', 'recaptcha_v2', 'recaptcha_v3'] as $cp): ?>
            <option value="<?= $cp ?>" <?= ($s['security']['captcha_provider'] ?? 'none') === $cp ? 'selected' : '' ?>><?= $cp ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
  </div>
  <button type="submit" class="adm-btn">Save Website Settings</button>
</form>

<?php
use Nexora\Core\Csrf;
use Nexora\Core\View;
?>
<div class="auth-page">
  <div class="auth-box">
    <h1 style="margin:0 0 0.35rem;font-size:1.4rem;">Set New Password</h1>
    <p style="margin:0 0 1.25rem;font-size:0.88rem;color:#64748B;">Choose a strong password (minimum 10 characters).</p>
    <?php if (!empty($error)): ?><div class="adm-flash-err"><?= View::e($error) ?></div><?php endif; ?>
    <form action="/admin/reset-password" method="POST">
      <?= Csrf::inputField() ?>
      <input type="hidden" name="token" value="<?= View::e($token ?? '') ?>">
      <div style="margin-bottom:1rem;">
        <label for="rp-pw" style="display:block;font-weight:600;font-size:0.86rem;margin-bottom:0.3rem;">New Password</label>
        <input id="rp-pw" class="adm-input" type="password" name="password" required minlength="10">
      </div>
      <div style="margin-bottom:1.25rem;">
        <label for="rp-pw2" style="display:block;font-weight:600;font-size:0.86rem;margin-bottom:0.3rem;">Confirm Password</label>
        <input id="rp-pw2" class="adm-input" type="password" name="password_confirm" required minlength="10">
      </div>
      <button type="submit" class="adm-btn" style="width:100%;justify-content:center;">Update Password</button>
    </form>
  </div>
</div>

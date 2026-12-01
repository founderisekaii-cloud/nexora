<?php
use Nexora\Core\Csrf;
use Nexora\Core\View;
?>
<div class="auth-page">
  <div class="auth-box">
    <h1 style="margin:0 0 0.35rem;font-size:1.5rem;color:#071426;">Nexora Admin Portal</h1>
    <p style="margin:0 0 1.5rem;font-size:0.9rem;color:#64748B;">Sign in with your authorized role credentials.</p>
    <?php if (!empty($error)): ?><div class="adm-flash-err"><?= View::e($error) ?></div><?php endif; ?>
    <?php if (!empty($success)): ?><div class="adm-flash-ok"><?= View::e($success) ?></div><?php endif; ?>

    <form action="/admin/login" method="POST">
      <?= Csrf::inputField() ?>
      <div style="margin-bottom:1rem;">
        <label for="adm-email" style="display:block;font-weight:600;font-size:0.86rem;margin-bottom:0.3rem;">Email Address</label>
        <input id="adm-email" class="adm-input" type="email" name="email" required autocomplete="username">
      </div>
      <div style="margin-bottom:1.25rem;">
        <label for="adm-pass" style="display:block;font-weight:600;font-size:0.86rem;margin-bottom:0.3rem;">Password</label>
        <input id="adm-pass" class="adm-input" type="password" name="password" required autocomplete="current-password">
      </div>
      <button type="submit" class="adm-btn" style="width:100%;justify-content:center;padding:0.75rem;">Sign In</button>
    </form>
    <div style="display:flex;justify-content:space-between;margin-top:1.25rem;font-size:0.84rem;">
      <a href="/admin/forgot-password">Forgot password?</a>
      <a href="/">&larr; Back to Website</a>
    </div>
  </div>
</div>

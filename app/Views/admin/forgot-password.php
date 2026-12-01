<?php
use Nexora\Core\Csrf;
use Nexora\Core\View;
?>
<div class="auth-page">
  <div class="auth-box">
    <h1 style="margin:0 0 0.35rem;font-size:1.4rem;">Reset Admin Password</h1>
    <p style="margin:0 0 1.25rem;font-size:0.88rem;color:#64748B;">Enter your registered admin email to receive a one-time reset link.</p>
    <?php if (!empty($error)): ?><div class="adm-flash-err"><?= View::e($error) ?></div><?php endif; ?>
    <?php if (!empty($success)): ?><div class="adm-flash-ok"><?= View::e($success) ?></div><?php endif; ?>
    <form action="/admin/forgot-password" method="POST">
      <?= Csrf::inputField() ?>
      <div style="margin-bottom:1.25rem;">
        <label for="fp-email" style="display:block;font-weight:600;font-size:0.86rem;margin-bottom:0.3rem;">Admin Email</label>
        <input id="fp-email" class="adm-input" type="email" name="email" required>
      </div>
      <button type="submit" class="adm-btn" style="width:100%;justify-content:center;">Send Reset Link</button>
    </form>
    <p style="margin-top:1.2rem;font-size:0.85rem;"><a href="/admin/login">&larr; Back to Login</a></p>
  </div>
</div>

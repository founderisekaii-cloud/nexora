<?php use Nexora\Core\View; ?>
<div class="adm-card" style="max-width:640px;margin:2rem auto;text-align:center;">
  <h1 style="margin-top:0;color:#DC2626;">403 &mdash; Access Denied</h1>
  <p>Your account does not have the required permission (<code><?= View::e($requiredPermission ?? 'restricted') ?></code>) to perform this action.</p>
  <a href="/admin" class="adm-btn">Return to Dashboard</a>
</div>

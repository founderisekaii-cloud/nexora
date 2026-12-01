<?php
use Nexora\Core\Csrf;
use Nexora\Core\View;
?>
<h1 style="margin-top:0;">Roles &amp; Server-Enforced Permissions</h1>
<?php foreach ($roles as $role): ?>
  <div class="adm-card">
    <h2 style="margin-top:0;font-size:1.1rem;"><?= View::e($role['name']) ?> <small style="color:var(--adm-muted);">(<code><?= View::e($role['slug']) ?></code>)</small></h2>
    <p style="font-size:0.88rem;color:var(--adm-muted);"><?= View::e($role['description'] ?? '') ?></p>
    <form action="/admin/roles/permissions" method="POST">
      <?= Csrf::inputField() ?>
      <input type="hidden" name="role_id" value="<?= (int) $role['id'] ?>">
      <div style="display:grid;grid-template-columns:repeat(3, minmax(0,1fr));gap:0.5rem;margin-bottom:1rem;">
        <?php foreach ($permissions as $perm): ?>
          <label style="font-size:0.84rem;display:flex;gap:0.4rem;align-items:center;">
            <input type="checkbox" name="permission_ids[]" value="<?= (int) $perm['id'] ?>"
              <?= in_array((int) $perm['id'], $role['permission_ids'], true) ? 'checked' : '' ?>
              <?= $role['slug'] === 'super_admin' ? 'disabled' : '' ?>>
            <span><?= View::e($perm['name']) ?></span>
          </label>
        <?php endforeach; ?>
      </div>
      <?php if ($role['slug'] !== 'super_admin'): ?>
        <button type="submit" class="adm-btn adm-btn-sm">Save Role Permissions</button>
      <?php else: ?>
        <span style="font-size:0.82rem;color:var(--adm-muted);">Super Admin always holds full permissions.</span>
      <?php endif; ?>
    </form>
  </div>
<?php endforeach; ?>

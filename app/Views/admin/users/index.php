<?php
use Nexora\Core\Csrf;
use Nexora\Core\View;
?>
<h1 style="margin-top:0;">Admin Users</h1>
<?php if (\Nexora\Core\Auth::can('users.manage')): ?>
<div class="adm-card">
  <h2 style="margin-top:0;font-size:1.05rem;">Create Admin User</h2>
  <form action="/admin/users/create" method="POST" style="display:grid;grid-template-columns:1fr 1fr 1fr 1fr auto;gap:0.75rem;align-items:end;">
    <?= Csrf::inputField() ?>
    <div><label style="font-size:0.8rem;">Full Name *</label><input class="adm-input" name="full_name" required></div>
    <div><label style="font-size:0.8rem;">Email *</label><input class="adm-input" type="email" name="email" required></div>
    <div><label style="font-size:0.8rem;">Password (min 10) *</label><input class="adm-input" type="password" name="password" required minlength="10"></div>
    <div>
      <label style="font-size:0.8rem;">Role *</label>
      <select class="adm-select" name="role_id">
        <?php foreach ($roles as $r): ?>
          <option value="<?= (int) $r['id'] ?>"><?= View::e($r['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <button type="submit" class="adm-btn">Create</button>
  </form>
</div>
<?php endif; ?>

<div class="adm-card">
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Last Login</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($users as $u): $currentRoleId = (int) ($u['roles'][0]['id'] ?? 0); ?>
          <tr>
            <td><strong><?= View::e($u['full_name']) ?></strong></td>
            <td><?= View::e($u['email']) ?></td>
            <td><?= View::e($u['roles'][0]['name'] ?? 'None') ?></td>
            <td><span class="adm-badge"><?= View::e($u['status']) ?></span></td>
            <td><?= View::e((string) ($u['last_login_at'] ?? 'Never')) ?></td>
            <td>
              <?php if (\Nexora\Core\Auth::can('users.manage')): ?>
                <form action="/admin/users/<?= (int) $u['id'] ?>/update" method="POST" style="display:flex;gap:0.4rem;margin:0;">
                  <?= Csrf::inputField() ?>
                  <select name="role_id" class="adm-select" style="width:auto;">
                    <?php foreach ($roles as $r): ?>
                      <option value="<?= (int) $r['id'] ?>" <?= $currentRoleId === (int) $r['id'] ? 'selected' : '' ?>><?= View::e($r['name']) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <select name="status" class="adm-select" style="width:auto;">
                    <?php foreach (['active', 'inactive', 'suspended'] as $st): ?>
                      <option value="<?= $st ?>" <?= $u['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                    <?php endforeach; ?>
                  </select>
                  <button type="submit" class="adm-btn adm-btn-sm">Update</button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

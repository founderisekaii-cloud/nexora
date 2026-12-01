<?php
use Nexora\Core\Csrf;
use Nexora\Core\View;
?>
<h1 style="margin-top:0;">301 / 302 Redirect Manager</h1>
<div class="adm-card">
  <form action="/admin/seo/redirects/save" method="POST" style="display:flex;gap:0.75rem;flex-wrap:wrap;align-items:end;">
    <?= Csrf::inputField() ?>
    <div><label style="display:block;font-size:0.82rem;">Source Path *</label><input class="adm-input" name="source_path" required placeholder="/old-page"></div>
    <div style="flex:1;min-width:240px;"><label style="display:block;font-size:0.82rem;">Target URL *</label><input class="adm-input" name="target_url" required placeholder="/new-page"></div>
    <div>
      <label style="display:block;font-size:0.82rem;">Code</label>
      <select class="adm-select" name="status_code">
        <option value="301">301 Permanent</option>
        <option value="302">302 Temporary</option>
      </select>
    </div>
    <button type="submit" class="adm-btn">Add Redirect</button>
  </form>
</div>

<div class="adm-card">
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead><tr><th>Source</th><th>Target</th><th>Code</th><th>Hits</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($redirects as $r): ?>
          <tr>
            <td><code><?= View::e($r['source_path']) ?></code></td>
            <td><?= View::e($r['target_url']) ?></td>
            <td><?= (int) $r['status_code'] ?></td>
            <td><?= (int) $r['hit_count'] ?></td>
            <td>
              <form action="/admin/seo/redirects/<?= (int) $r['id'] ?>/delete" method="POST" style="margin:0;">
                <?= Csrf::inputField() ?>
                <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm" data-confirm="Delete redirect?">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($redirects)): ?><tr><td colspan="5">No redirects configured.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php
use Nexora\Core\Csrf;
use Nexora\Core\View;
?>
<h1 style="margin-top:0;">Media &amp; File Library</h1>
<div class="adm-card">
  <h2 style="margin-top:0;font-size:1.05rem;">Upload Public Image (JPG, PNG, WebP, AVIF)</h2>
  <form action="/admin/media/upload" method="POST" enctype="multipart/form-data" style="display:flex;gap:0.75rem;flex-wrap:wrap;align-items:end;">
    <?= Csrf::inputField() ?>
    <div><label style="display:block;font-size:0.82rem;">Image File *</label><input class="adm-input" type="file" name="media_file" accept=".jpg,.jpeg,.png,.webp,.avif" required></div>
    <div style="flex:1;min-width:220px;"><label style="display:block;font-size:0.82rem;">Alt Text</label><input class="adm-input" name="alt_text" placeholder="Descriptive accessible alt text"></div>
    <button type="submit" class="adm-btn">Upload Image</button>
  </form>
</div>

<div class="adm-card">
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead><tr><th>File</th><th>Category</th><th>Path</th><th>Size</th><th>Uploaded</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($files as $f): ?>
          <tr>
            <td><strong><?= View::e($f['original_name']) ?></strong><br><small><?= View::e($f['mime_type']) ?></small></td>
            <td><span class="adm-badge"><?= View::e($f['category']) ?></span></td>
            <td><code><?= View::e($f['disk_path']) ?></code></td>
            <td><?= round(((int) $f['file_size_bytes']) / 1024, 1) ?> KB</td>
            <td><?= View::e(substr((string) $f['created_at'], 0, 16)) ?></td>
            <td>
              <?php if ($f['category'] === 'media'): ?>
                <form action="/admin/media/<?= (int) $f['id'] ?>/delete" method="POST" style="margin:0;">
                  <?= Csrf::inputField() ?>
                  <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm" data-confirm="Delete media file?">Delete</button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

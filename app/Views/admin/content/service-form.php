<?php
use Nexora\Core\Csrf;
use Nexora\Core\View;
$s = $service;
?>
<h1 style="margin-top:0;">Edit Service Page: <?= View::e($s['title']) ?></h1>
<div class="adm-card">
  <form action="/admin/content/services/save" method="POST">
    <?= Csrf::inputField() ?>
    <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
      <div><label>Title *</label><input class="adm-input" name="title" required value="<?= View::e($s['title']) ?>"></div>
      <div>
        <label>Status</label>
        <select class="adm-select" name="status">
          <option value="published" <?= $s['status'] === 'published' ? 'selected' : '' ?>>published</option>
          <option value="draft" <?= $s['status'] === 'draft' ? 'selected' : '' ?>>draft</option>
        </select>
      </div>
    </div>
    <div style="margin-top:1rem;"><label>Subtitle *</label><input class="adm-input" name="subtitle" required value="<?= View::e($s['subtitle']) ?>"></div>
    <div style="margin-top:1rem;"><label>Hero Summary *</label><textarea class="adm-textarea" name="hero_summary" rows="3" required><?= View::e($s['hero_summary']) ?></textarea></div>
    <div style="margin-top:1rem;"><label>Overview HTML *</label><textarea class="adm-textarea" name="overview_html" rows="6" required><?= View::e($s['overview_html']) ?></textarea></div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-top:1rem;">
      <div><label>CTA Heading</label><input class="adm-input" name="cta_heading" value="<?= View::e($s['cta_heading'] ?? '') ?>"></div>
      <div><label>CTA Text</label><input class="adm-input" name="cta_text" value="<?= View::e($s['cta_text'] ?? '') ?>"></div>
    </div>
    <div style="margin:1rem 0;"><label><input type="checkbox" name="is_featured" value="1" <?= !empty($s['is_featured']) ? 'checked' : '' ?>> Featured on Homepage</label></div>
    <button type="submit" class="adm-btn">Save Service Page</button>
    <a href="/admin/content/services" class="adm-btn adm-btn-secondary">Cancel</a>
  </form>
</div>

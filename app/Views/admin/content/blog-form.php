<?php
use Nexora\Core\Csrf;
use Nexora\Core\View;
$p = $post ?? [];
$tags = !empty($p['tags_json']) ? implode(', ', json_decode((string) $p['tags_json'], true) ?: []) : '';
?>
<h1 style="margin-top:0;"><?= !empty($p['id']) ? 'Edit Article' : 'New Article' ?></h1>
<div class="adm-card">
  <form action="/admin/content/blog/save" method="POST">
    <?= Csrf::inputField() ?>
    <input type="hidden" name="id" value="<?= (int) ($p['id'] ?? 0) ?>">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
      <div><label>Title *</label><input class="adm-input" name="title" data-slug-source required value="<?= View::e($p['title'] ?? '') ?>"></div>
      <div><label>Slug *</label><input class="adm-input" name="slug" data-slug-target required value="<?= View::e($p['slug'] ?? '') ?>"></div>
      <div>
        <label>Category</label>
        <select class="adm-select" name="category_id">
          <?php foreach ($categories as $cat): ?>
            <option value="<?= (int) $cat['id'] ?>" <?= (int) ($p['category_id'] ?? 0) === (int) $cat['id'] ? 'selected' : '' ?>><?= View::e($cat['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label>Status</label>
        <select class="adm-select" name="status">
          <?php foreach (['draft', 'published', 'archived'] as $st): ?>
            <option value="<?= $st ?>" <?= ($p['status'] ?? 'draft') === $st ? 'selected' : '' ?>><?= $st ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div><label>Reading Time (mins)</label><input class="adm-input" type="number" name="reading_time_minutes" value="<?= (int) ($p['reading_time_minutes'] ?? 5) ?>"></div>
      <div><label>Tags (comma separated)</label><input class="adm-input" name="tags_csv" value="<?= View::e($tags) ?>"></div>
    </div>
    <div style="margin-top:1rem;"><label>Excerpt *</label><textarea class="adm-textarea" name="excerpt" rows="2" required><?= View::e($p['excerpt'] ?? '') ?></textarea></div>
    <div style="margin-top:1rem;"><label>Article HTML Content *</label><textarea class="adm-textarea" name="content_html" rows="10" required><?= View::e($p['content_html'] ?? '') ?></textarea></div>
    <div style="margin:1rem 0;"><label><input type="checkbox" name="is_featured" value="1" <?= !empty($p['is_featured']) ? 'checked' : '' ?>> Featured Article</label></div>
    <button type="submit" class="adm-btn">Save Article</button>
    <a href="/admin/content/blog" class="adm-btn adm-btn-secondary">Cancel</a>
  </form>
</div>

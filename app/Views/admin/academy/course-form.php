<?php
use Nexora\Core\Csrf;
use Nexora\Core\View;
$c = $course ?? [];
$syllabus = !empty($c['syllabus_json']) ? implode("\n", json_decode((string) $c['syllabus_json'], true) ?: []) : '';
$outcomes = !empty($c['outcomes_json']) ? implode("\n", json_decode((string) $c['outcomes_json'], true) ?: []) : '';
?>
<h1 style="margin-top:0;"><?= !empty($c['id']) ? 'Edit Course' : 'Create Course' ?></h1>
<div class="adm-card">
  <form action="/admin/academy/courses/save" method="POST">
    <?= Csrf::inputField() ?>
    <input type="hidden" name="id" value="<?= (int) ($c['id'] ?? 0) ?>">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
      <div><label>Course Title *</label><input class="adm-input" name="title" data-slug-source required value="<?= View::e($c['title'] ?? '') ?>"></div>
      <div><label>URL Slug *</label><input class="adm-input" name="slug" data-slug-target required value="<?= View::e($c['slug'] ?? '') ?>"></div>
      <div><label>Category *</label><input class="adm-input" name="category" required value="<?= View::e($c['category'] ?? '') ?>"></div>
      <div>
        <label>Level *</label>
        <select class="adm-select" name="level">
          <?php foreach (['Beginner', 'Intermediate', 'Advanced', 'All Levels'] as $lvl): ?>
            <option value="<?= $lvl ?>" <?= ($c['level'] ?? 'All Levels') === $lvl ? 'selected' : '' ?>><?= $lvl ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div><label>Delivery Mode *</label><input class="adm-input" name="delivery_mode" required value="<?= View::e($c['delivery_mode'] ?? 'Classroom / Live Online / Hybrid') ?>"></div>
      <div><label>Duration *</label><input class="adm-input" name="duration" required value="<?= View::e($c['duration'] ?? '12 Weeks') ?>"></div>
      <div><label>Schedule Info</label><input class="adm-input" name="schedule_info" value="<?= View::e($c['schedule_info'] ?? '') ?>"></div>
      <div><label>Fee Display</label><input class="adm-input" name="fee_display" value="<?= View::e($c['fee_display'] ?? 'Request Fee Details') ?>"></div>
      <div>
        <label>Status</label>
        <select class="adm-select" name="status">
          <?php foreach (['published', 'draft', 'archived'] as $st): ?>
            <option value="<?= $st ?>" <?= ($c['status'] ?? 'published') === $st ? 'selected' : '' ?>><?= $st ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div><label>Sort Order</label><input class="adm-input" type="number" name="sort_order" value="<?= (int) ($c['sort_order'] ?? 0) ?>"></div>
    </div>
    <div style="margin-top:1rem;"><label>Prerequisites</label><input class="adm-input" name="prerequisites" value="<?= View::e($c['prerequisites'] ?? '') ?>"></div>
    <div style="margin-top:1rem;"><label>Summary *</label><textarea class="adm-textarea" name="summary" rows="3" required><?= View::e($c['summary'] ?? '') ?></textarea></div>
    <div style="margin-top:1rem;"><label>Syllabus Modules (one per line)</label><textarea class="adm-textarea" name="syllabus_text" rows="5"><?= View::e($syllabus) ?></textarea></div>
    <div style="margin-top:1rem;"><label>Learning Outcomes (one per line)</label><textarea class="adm-textarea" name="outcomes_text" rows="4"><?= View::e($outcomes) ?></textarea></div>
    <div style="margin:1rem 0;"><label><input type="checkbox" name="is_featured" value="1" <?= !empty($c['is_featured']) ? 'checked' : '' ?>> Feature on Homepage</label></div>
    <button type="submit" class="adm-btn">Save Course</button>
    <a href="/admin/academy/courses" class="adm-btn adm-btn-secondary">Cancel</a>
  </form>
</div>

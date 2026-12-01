<?php
use Nexora\Core\Csrf;
use Nexora\Core\View;
$it = $item ?? [];
$tech = !empty($it['tech_stack_json']) ? implode(', ', json_decode((string) $it['tech_stack_json'], true) ?: []) : '';
$deliv = !empty($it['deliverables_json']) ? implode("\n", json_decode((string) $it['deliverables_json'], true) ?: []) : '';
?>
<h1 style="margin-top:0;"><?= !empty($it['id']) ? 'Edit Portfolio Project' : 'New Portfolio Project' ?></h1>
<div class="adm-card">
  <form action="/admin/content/portfolio/save" method="POST">
    <?= Csrf::inputField() ?>
    <input type="hidden" name="id" value="<?= (int) ($it['id'] ?? 0) ?>">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
      <div><label>Title *</label><input class="adm-input" name="title" data-slug-source required value="<?= View::e($it['title'] ?? '') ?>"></div>
      <div><label>Slug *</label><input class="adm-input" name="slug" data-slug-target required value="<?= View::e($it['slug'] ?? '') ?>"></div>
      <div>
        <label>Division</label>
        <select class="adm-select" name="division">
          <?php foreach (['it_solutions', 'consulting', 'academy', 'talent_solutions'] as $div): ?>
            <option value="<?= $div ?>" <?= ($it['division'] ?? 'it_solutions') === $div ? 'selected' : '' ?>><?= $div ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div><label>Industry *</label><input class="adm-input" name="industry" required value="<?= View::e($it['industry'] ?? '') ?>"></div>
      <div><label>Client / Context Label *</label><input class="adm-input" name="client_label" required value="<?= View::e($it['client_label'] ?? 'Confidential Client / Reference Blueprint') ?>"></div>
      <div>
        <label>Status</label>
        <select class="adm-select" name="status">
          <?php foreach (['published', 'draft', 'archived'] as $st): ?>
            <option value="<?= $st ?>" <?= ($it['status'] ?? 'published') === $st ? 'selected' : '' ?>><?= $st ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div><label>Tech Stack (comma separated)</label><input class="adm-input" name="tech_csv" value="<?= View::e($tech) ?>"></div>
      <div><label>Sort Order</label><input class="adm-input" type="number" name="sort_order" value="<?= (int) ($it['sort_order'] ?? 0) ?>"></div>
    </div>
    <div style="margin-top:1rem;"><label>Summary *</label><textarea class="adm-textarea" name="summary" rows="2" required><?= View::e($it['summary'] ?? '') ?></textarea></div>
    <div style="margin-top:1rem;"><label>Challenge HTML</label><textarea class="adm-textarea" name="challenge_html" rows="3"><?= View::e($it['challenge_html'] ?? '') ?></textarea></div>
    <div style="margin-top:1rem;"><label>Solution HTML</label><textarea class="adm-textarea" name="solution_html" rows="3"><?= View::e($it['solution_html'] ?? '') ?></textarea></div>
    <div style="margin-top:1rem;"><label>Impact / Notes HTML</label><textarea class="adm-textarea" name="impact_html" rows="3"><?= View::e($it['impact_html'] ?? '') ?></textarea></div>
    <div style="margin-top:1rem;"><label>Deliverables (one per line)</label><textarea class="adm-textarea" name="deliverables_text" rows="3"><?= View::e($deliv) ?></textarea></div>
    <div style="margin:1rem 0;">
      <label><input type="checkbox" name="is_case_study" value="1" <?= !isset($it['is_case_study']) || !empty($it['is_case_study']) ? 'checked' : '' ?>> Include in Case Studies</label>
      <label style="margin-left:1rem;"><input type="checkbox" name="is_featured" value="1" <?= !empty($it['is_featured']) ? 'checked' : '' ?>> Feature on Homepage</label>
    </div>
    <button type="submit" class="adm-btn">Save Project</button>
    <a href="/admin/content/portfolio" class="adm-btn adm-btn-secondary">Cancel</a>
  </form>
</div>

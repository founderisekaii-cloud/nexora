<?php
use Nexora\Core\Csrf;
use Nexora\Core\View;
?>
<h1 style="margin-top:0;">SEO Metadata Manager</h1>

<div class="adm-card">
  <h2 style="margin-top:0;font-size:1.1rem;">Add or Update Route SEO Metadata</h2>
  <form action="/admin/seo/save" method="POST">
    <?= Csrf::inputField() ?>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.9rem;">
      <div><label>Route Path *</label><input class="adm-input" name="route_pattern" required placeholder="/services/web-development"></div>
      <div><label>Focus Topic</label><input class="adm-input" name="focus_topic" placeholder="Custom Web Development"></div>
      <div><label>SEO Title *</label><input class="adm-input" name="seo_title" required></div>
      <div><label>Canonical URL (optional)</label><input class="adm-input" type="url" name="canonical_url" placeholder="https://..."></div>
      <div><label>Open Graph Image URL</label><input class="adm-input" name="og_image" placeholder="/assets/img/brand/og-default.svg"></div>
      <div>
        <label>Robots Directive *</label>
        <select class="adm-select" name="robots_directive">
          <option value="index, follow">index, follow</option>
          <option value="noindex, follow">noindex, follow</option>
          <option value="noindex, nofollow">noindex, nofollow</option>
        </select>
      </div>
      <div>
        <label>Schema Type *</label>
        <select class="adm-select" name="schema_type">
          <?php foreach (['WebPage', 'Organization', 'AboutPage', 'ContactPage', 'Service', 'Course', 'Article', 'EducationalOrganization'] as $st): ?>
            <option value="<?= $st ?>"><?= $st ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div style="margin-top:0.9rem;"><label>Meta Description *</label><textarea class="adm-textarea" name="meta_description" rows="2" required></textarea></div>
    <button type="submit" class="adm-btn" style="margin-top:1rem;">Save SEO Entry</button>
  </form>
</div>

<div class="adm-card">
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead><tr><th>Route</th><th>SEO Title</th><th>Focus Topic</th><th>Robots</th><th>Schema</th></tr></thead>
      <tbody>
        <?php foreach ($entries as $e): ?>
          <tr>
            <td><code><?= View::e($e['route_pattern']) ?></code></td>
            <td><strong><?= View::e($e['seo_title']) ?></strong><br><small><?= View::e($e['meta_description']) ?></small></td>
            <td><?= View::e($e['focus_topic'] ?? '-') ?></td>
            <td><?= View::e($e['robots_directive']) ?></td>
            <td><?= View::e($e['schema_type']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

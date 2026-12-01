<?php
use Nexora\Core\Csrf;
use Nexora\Core\View;
?>
<h1 style="margin-top:0;">Job Listings Management</h1>

<?php if (\Nexora\Core\Auth::can('talent.manage')): ?>
<div class="adm-card">
  <h2 style="margin-top:0;font-size:1.1rem;">Create Job Vacancy</h2>
  <form action="/admin/talent/jobs/save" method="POST">
    <?= Csrf::inputField() ?>
    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:0.85rem;">
      <div><label>Job Title *</label><input class="adm-input" name="title" data-slug-source required></div>
      <div><label>Slug *</label><input class="adm-input" name="slug" data-slug-target required></div>
      <div><label>Department *</label><input class="adm-input" name="department" required value="Engineering"></div>
      <div>
        <label>Division</label>
        <select class="adm-select" name="division">
          <option value="it_solutions">IT Solutions</option>
          <option value="consulting">Consulting</option>
          <option value="academy">Academy</option>
          <option value="talent_solutions">Talent Solutions</option>
          <option value="corporate">Corporate</option>
        </select>
      </div>
      <div>
        <label>Employment Type</label>
        <select class="adm-select" name="employment_type">
          <option value="Full-time">Full-time</option>
          <option value="Contract">Contract</option>
          <option value="Part-time">Part-time</option>
          <option value="Internship">Internship</option>
        </select>
      </div>
      <div>
        <label>Work Mode</label>
        <select class="adm-select" name="work_mode">
          <option value="Hybrid">Hybrid</option>
          <option value="On-site">On-site</option>
          <option value="Remote">Remote</option>
        </select>
      </div>
      <div><label>Location *</label><input class="adm-input" name="location" required value="Navi Mumbai / Mumbai, India"></div>
      <div><label>Experience Range *</label><input class="adm-input" name="experience_range" required value="2 - 4 Years"></div>
      <div><label>Compensation Display</label><input class="adm-input" name="salary_display" value="Competitive"></div>
    </div>
    <div style="margin-top:0.85rem;"><label>Role Summary *</label><textarea class="adm-textarea" name="summary" rows="2" required></textarea></div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.85rem;margin-top:0.85rem;">
      <div><label>Responsibilities (one per line)</label><textarea class="adm-textarea" name="responsibilities_text" rows="3"></textarea></div>
      <div><label>Requirements (one per line)</label><textarea class="adm-textarea" name="requirements_text" rows="3"></textarea></div>
    </div>
    <div style="margin:0.85rem 0;">
      <label><input type="checkbox" name="is_active" value="1" checked> Active Vacancy</label>
      <label style="margin-left:1rem;"><input type="checkbox" name="is_featured" value="1"> Featured</label>
    </div>
    <button type="submit" class="adm-btn">Publish Job</button>
  </form>
</div>
<?php endif; ?>

<div class="adm-card">
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead><tr><th>Title</th><th>Department</th><th>Type</th><th>Location</th><th>Active</th></tr></thead>
      <tbody>
        <?php foreach ($jobs as $j): ?>
          <tr>
            <td><strong><?= View::e($j['title']) ?></strong></td>
            <td><?= View::e($j['department']) ?></td>
            <td><?= View::e($j['employment_type']) ?> (<?= View::e($j['work_mode']) ?>)</td>
            <td><?= View::e($j['location']) ?></td>
            <td><span class="adm-badge"><?= (int) $j['is_active'] === 1 ? 'Active' : 'Closed' ?></span></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

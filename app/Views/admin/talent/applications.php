<?php
use Nexora\Core\Csrf;
use Nexora\Core\View;
?>
<h1 style="margin-top:0;">Applications &amp; Recruitment Pipeline</h1>

<div style="display:flex;gap:0.5rem;margin-bottom:1rem;flex-wrap:wrap;">
  <a href="/admin/talent/applications?tab=jobs" class="adm-btn <?= $tab === 'jobs' ? '' : 'adm-btn-secondary' ?>">Job &amp; Candidate Pool (<?= (int) $jobApps['total'] ?>)</a>
  <a href="/admin/talent/applications?tab=internships" class="adm-btn <?= $tab === 'internships' ? '' : 'adm-btn-secondary' ?>">Internships (<?= (int) $internApps['total'] ?>)</a>
  <a href="/admin/talent/applications?tab=employers" class="adm-btn <?= $tab === 'employers' ? '' : 'adm-btn-secondary' ?>">Employer Enquiries (<?= (int) $employerEnq['total'] ?>)</a>
</div>

<div class="adm-card">
  <?php if ($tab === 'internships'): ?>
    <div class="adm-table-wrap">
      <table class="adm-table">
        <thead><tr><th>Ref</th><th>Applicant</th><th>College / Degree</th><th>Track</th><th>Resume</th><th>Status</th></tr></thead>
        <tbody>
          <?php foreach ($internApps['items'] as $ia): ?>
            <tr>
              <td><code><?= View::e($ia['reference_code']) ?></code></td>
              <td><strong><?= View::e($ia['full_name']) ?></strong><br><small><?= View::e($ia['email']) ?> &bull; <?= View::e($ia['phone']) ?></small></td>
              <td><?= View::e($ia['college_university']) ?><br><small><?= View::e($ia['degree_branch']) ?></small></td>
              <td><?= View::e($ia['track']) ?></td>
              <td>
                <?php if (!empty($ia['resume_uuid'])): ?>
                  <a href="/admin/talent/resume/<?= View::e($ia['resume_uuid']) ?>">Download</a>
                <?php else: ?>-<?php endif; ?>
              </td>
              <td>
                <form action="/admin/talent/applications/status" method="POST" style="display:flex;gap:0.35rem;">
                  <?= Csrf::inputField() ?>
                  <input type="hidden" name="kind" value="internship">
                  <input type="hidden" name="id" value="<?= (int) $ia['id'] ?>">
                  <select name="status" class="adm-select" style="width:auto;">
                    <?php foreach (['received', 'shortlisted', 'interviewing', 'offered', 'rejected', 'archived'] as $st): ?>
                      <option value="<?= $st ?>" <?= $ia['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                    <?php endforeach; ?>
                  </select>
                  <button type="submit" class="adm-btn adm-btn-sm">Save</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php elseif ($tab === 'employers'): ?>
    <div class="adm-table-wrap">
      <table class="adm-table">
        <thead><tr><th>Ref</th><th>Company / Contact</th><th>Requirements</th><th>Status</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($employerEnq['items'] as $ee): ?>
            <tr>
              <td><code><?= View::e($ee['reference_code']) ?></code></td>
              <td><strong><?= View::e($ee['company']) ?></strong><br><small><?= View::e($ee['full_name']) ?> (<?= View::e($ee['email']) ?>)</small></td>
              <td><?= View::e($ee['service_interest']) ?></td>
              <td><span class="adm-badge"><?= View::e($ee['status']) ?></span></td>
              <td><a href="/admin/leads/<?= (int) $ee['id'] ?>">Open</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <div class="adm-table-wrap">
      <table class="adm-table">
        <thead><tr><th>Ref</th><th>Candidate</th><th>Role / Skills</th><th>Resume</th><th>Status</th></tr></thead>
        <tbody>
          <?php foreach ($jobApps['items'] as $ja): ?>
            <tr>
              <td><code><?= View::e($ja['reference_code']) ?></code></td>
              <td><strong><?= View::e($ja['full_name']) ?></strong><br><small><?= View::e($ja['email']) ?> &bull; <?= View::e($ja['phone']) ?></small></td>
              <td><?= View::e($ja['job_title'] ?: 'Candidate Pool') ?><br><small><?= View::e($ja['skills_tags'] ?: '-') ?></small></td>
              <td>
                <?php if (!empty($ja['resume_uuid'])): ?>
                  <a href="/admin/talent/resume/<?= View::e($ja['resume_uuid']) ?>">Download</a>
                <?php else: ?>-<?php endif; ?>
              </td>
              <td>
                <form action="/admin/talent/applications/status" method="POST" style="display:flex;gap:0.35rem;">
                  <?= Csrf::inputField() ?>
                  <input type="hidden" name="kind" value="job">
                  <input type="hidden" name="id" value="<?= (int) $ja['id'] ?>">
                  <select name="status" class="adm-select" style="width:auto;">
                    <?php foreach (['received', 'screening', 'shortlisted', 'interviewing', 'offered', 'hired', 'rejected', 'archived'] as $st): ?>
                      <option value="<?= $st ?>" <?= $ja['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                    <?php endforeach; ?>
                  </select>
                  <button type="submit" class="adm-btn adm-btn-sm">Save</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

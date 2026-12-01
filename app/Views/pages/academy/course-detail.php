<?php
use Nexora\Core\Csrf;
use Nexora\Core\View;
?>
<section class="page-hero">
  <div class="container">
    <?= View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs ?? []]) ?>
    <span class="eyebrow"><?= View::e($course['category']) ?> &bull; <?= View::e($course['level']) ?></span>
    <h1 style="margin-top:0.85rem;"><?= View::e($course['title']) ?></h1>
    <p class="lead-text"><?= View::e($course['summary']) ?></p>
  </div>
</section>

<section class="section">
  <div class="container grid-2" style="align-items:start;">
    <div>
      <div class="card" style="margin-bottom:1.5rem;">
        <h2 style="font-size:1.35rem;">Program Details</h2>
        <p style="margin:0.4rem 0;"><strong>Duration:</strong> <?= View::e($course['duration']) ?></p>
        <p style="margin:0.4rem 0;"><strong>Delivery Mode:</strong> <?= View::e($course['delivery_mode']) ?></p>
        <p style="margin:0.4rem 0;"><strong>Schedule:</strong> <?= View::e($course['schedule_info'] ?: 'Flexible Batches') ?></p>
        <p style="margin:0.4rem 0;"><strong>Prerequisites:</strong> <?= View::e($course['prerequisites'] ?: 'None') ?></p>
        <p style="margin:0.4rem 0 0;"><strong>Fee Info:</strong> <?= View::e($course['fee_display'] ?: 'Contact us') ?></p>
      </div>

      <?php if (!empty($course['syllabus'])): ?>
        <h3>Curriculum Modules</h3>
        <ul>
          <?php foreach ($course['syllabus'] as $mod): ?>
            <li style="margin-bottom:0.45rem;"><?= View::e($mod) ?></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

      <?php if (!empty($course['outcomes'])): ?>
        <h3 style="margin-top:1.75rem;">Learning Outcomes</h3>
        <ul>
          <?php foreach ($course['outcomes'] as $out): ?>
            <li style="margin-bottom:0.45rem;"><?= View::e($out) ?></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div>

    <div class="card">
      <h2>Training Enquiry &amp; Batch Schedule</h2>
      <p style="font-size:0.9rem;color:var(--text-secondary);">Request syllabus PDF, upcoming batch dates, and fee details.</p>
      <form action="/api/forms/course_enquiry" method="POST" data-nexora-form>
        <?= Csrf::inputField() ?>
        <input type="text" name="website_url_hp" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">
        <input type="hidden" name="course_id" value="<?= (int) $course['id'] ?>">
        <input type="hidden" name="course_title" value="<?= View::e($course['title']) ?>">
        <input type="hidden" name="enquiry_kind" value="individual">
        <input type="hidden" name="source_page" value="/academy/courses/<?= View::e($course['slug']) ?>">
        <div class="form-group"><label class="form-label" for="ce-name">Full Name *</label><input id="ce-name" class="form-control" name="full_name" required></div>
        <div class="form-group"><label class="form-label" for="ce-email">Email *</label><input id="ce-email" class="form-control" type="email" name="email" required></div>
        <div class="form-group"><label class="form-label" for="ce-phone">Phone / WhatsApp *</label><input id="ce-phone" class="form-control" type="tel" name="phone" required></div>
        <div class="form-group"><label class="form-label" for="ce-qual">Current Qualification / Role</label><input id="ce-qual" class="form-control" name="qualification" placeholder="e.g., B.E. CS / Working Professional"></div>
        <div class="form-group">
          <label class="form-label" for="ce-mode">Preferred Learning Mode</label>
          <select id="ce-mode" class="form-control" name="learning_mode">
            <option value="Hybrid">Hybrid</option>
            <option value="Live Online">Live Online</option>
            <option value="Classroom (Navi Mumbai)">Classroom (Navi Mumbai)</option>
          </select>
        </div>
        <div class="form-group"><label class="form-label" for="ce-msg">Questions / Goals *</label><textarea id="ce-msg" class="form-control" name="message" rows="3" required minlength="5"></textarea></div>
        <label style="display:flex;gap:0.5rem;align-items:flex-start;font-size:0.84rem;margin-bottom:0.9rem;">
          <input type="checkbox" name="consent_given" value="1" required>
          <span>I consent to Nexora Academy contacting me per the <a href="/privacy-policy">Privacy Policy</a>.</span>
        </label>
        <div data-form-status></div>
        <button type="submit" class="btn btn-primary" style="width:100%;">Request Course Details</button>
      </form>
    </div>
  </div>
</section>

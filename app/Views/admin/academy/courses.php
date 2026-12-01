<?php use Nexora\Core\View; ?>
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
  <h1 style="margin:0;">Nexora Academy Courses</h1>
  <?php if (\Nexora\Core\Auth::can('courses.manage')): ?>
    <a href="/admin/academy/courses/new" class="adm-btn">+ Add Course</a>
  <?php endif; ?>
</div>

<div class="adm-card">
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead><tr><th>Title</th><th>Category</th><th>Level</th><th>Duration</th><th>Status</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($courses as $c): ?>
          <tr>
            <td><strong><?= View::e($c['title']) ?></strong><br><small>/academy/courses/<?= View::e($c['slug']) ?></small></td>
            <td><?= View::e($c['category']) ?></td>
            <td><?= View::e($c['level']) ?></td>
            <td><?= View::e($c['duration']) ?></td>
            <td><span class="adm-badge"><?= View::e($c['status']) ?></span></td>
            <td><a href="/admin/academy/courses/<?= (int) $c['id'] ?>/edit" class="adm-btn adm-btn-secondary adm-btn-sm">Edit</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="adm-card">
  <h2 style="margin-top:0;font-size:1.1rem;">Recent Student &amp; Corporate Training Enquiries</h2>
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead><tr><th>Ref</th><th>Name</th><th>Email</th><th>Program / Subject</th><th>Status</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($enquiries as $e): ?>
          <tr>
            <td><code><?= View::e($e['reference_code']) ?></code></td>
            <td><?= View::e($e['full_name']) ?></td>
            <td><?= View::e($e['email']) ?></td>
            <td><?= View::e($e['service_interest'] ?: $e['subject']) ?></td>
            <td><span class="adm-badge"><?= View::e($e['status']) ?></span></td>
            <td><a href="/admin/leads/<?= (int) $e['id'] ?>">View</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

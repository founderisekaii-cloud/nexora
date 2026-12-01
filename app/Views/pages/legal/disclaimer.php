<?php
use Nexora\Core\View;
$company = $site['company'] ?? [];
?>
<section class="page-hero">
  <div class="container">
    <?= View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs ?? []]) ?>
    <h1>Disclaimer</h1>
    <p><?= View::e($company['legal_name'] ?? 'NEXORA TECHNOLOGIES PRIVATE LIMITED') ?></p>
  </div>
</section>
<section class="section">
  <div class="container" style="max-width:860px;">
    <h2>General Information</h2>
    <p>The technical articles, reference architectures, and service descriptions on this website are provided for general informational purposes and do not constitute binding legal, financial, or security guarantees without a formal written engagement.</p>
    <h2>Training &amp; Career Outcomes</h2>
    <p>Nexora Academy provides skill-focused technical education and project mentorship. Completion of courses or internships does not constitute an automatic guarantee of third-party employment or fixed compensation, as hiring decisions depend on individual performance and market demand.</p>
    <h2>Third-Party Links</h2>
    <p>External links (such as WhatsApp or technical references) are provided for convenience; Nexora Technologies does not control third-party privacy practices or availability.</p>
  </div>
</section>

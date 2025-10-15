<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/view.php';
render_header('Contact', 'page-contact');
?>
  <div class="center-wrap">
  <section class="section section--narrow centered">
    <h2 class="h-underline">Contact Us</h2>
    <div class="info-grid mt-2 slide-seq">
      <div class="card info-card"><span class="ic">✉️</span><div><div class="ttl">Email</div><div>support@example.com</div></div></div>
      <div class="card info-card"><span class="ic">📞</span><div><div class="ttl">Phone</div><div>+256 700 000 000</div></div></div>
      <div class="card info-card"><span class="ic">📍</span><div><div class="ttl">Address</div><div>Plot 1, Health Avenue, Kampala</div></div></div>
      <div class="card info-card"><span class="ic">🕒</span><div><div class="ttl">Hours</div><div>Mon–Fri, 8:00–17:00 EAT</div></div></div>
    </div>
    <p class="callout mt-2">For urgent medical issues please contact your local emergency services.</p>
  </section>
  </div>
<?php render_footer(); ?>



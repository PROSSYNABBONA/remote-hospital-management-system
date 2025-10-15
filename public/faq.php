<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/view.php';

render_header('FAQ', 'page-faq');
?>
  <section class="section section--narrow reveal">
    <h2 class="h-underline">Frequently Asked Questions</h2>
    <div class="accordion mt-2 reveal">
      <div class="item">
        <button type="button">How do I book an appointment? <span class="chev">›</span></button>
        <div class="panel">Register or login, then open Appointments to request a date and time.</div>
      </div>
      <div class="item">
        <button type="button">Can I have video calls? <span class="chev">›</span></button>
        <div class="panel">Yes. Your doctor can set a meeting link; join from Appointments.</div>
      </div>
      <div class="item">
        <button type="button">Are my records secure? <span class="chev">›</span></button>
        <div class="panel">We hash passwords, use CSRF tokens, and prepared SQL to reduce risk.</div>
      </div>
      <div class="item">
        <button type="button">Can doctors add diagnoses and medications? <span class="chev">›</span></button>
        <div class="panel">Yes. Records include diagnosis, vitals, and medications for clarity.</div>
      </div>
      <div class="item">
        <button type="button">How do I reset my password? <span class="chev">›</span></button>
        <div class="panel">Use the Contact page to reach support; self-service reset is coming soon.</div>
      </div>
      <div class="item">
        <button type="button">Which browsers are supported? <span class="chev">›</span></button>
        <div class="panel">Recent versions of Chrome, Edge, Firefox, and Safari are supported.</div>
      </div>
    </div>
  </section>
<?php render_footer(); ?>



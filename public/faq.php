<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/view.php';

render_header('FAQ', 'page-faq');
?>
  <section>
    <h2>Frequently Asked Questions</h2>
    <h3 class="mt-2">How do I book an appointment?</h3>
    <p>Register or login, then go to Appointments to request a slot.</p>
    <h3 class="mt-2">Are my records secure?</h3>
    <p>We use hashed passwords, CSRF protection, and prepared statements.</p>
  </section>
<?php render_footer(); ?>



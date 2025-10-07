<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/view.php';

render_header('Services', 'page-services');
?>
  <section>
    <h2>Services</h2>
    <ul>
      <li><strong>Teleconsultations</strong>: secure, real-time video sessions</li>
      <li><strong>Appointments</strong>: book and manage visits</li>
      <li><strong>Medical Records</strong>: view notes, vitals, and medications</li>
    </ul>
  </section>
<?php render_footer(); ?>



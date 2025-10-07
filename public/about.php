<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/view.php';

render_header('About', 'page-about');
?>
  <section>
    <h2>About Patient Centered Care</h2>
    <p>Our mission is to make healthcare accessible through teleconsultations, digital records, and smart scheduling.</p>
    <ul>
      <li>Remote consultations from anywhere</li>
      <li>Secure medical record management</li>
      <li>Easy appointment scheduling</li>
    </ul>
  </section>
<?php render_footer(); ?>



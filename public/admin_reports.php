<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/view.php';
require_once __DIR__ . '/../src/auth.php';

requireLogin();
requireRole('admin');

render_header('Reports', 'page-admin-reports');
?>
  <section>
    <h2>Reports</h2>
    <p class="muted">Export platform metrics and usage data.</p>
  </section>
<?php render_footer(); ?>



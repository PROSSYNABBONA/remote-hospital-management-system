<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/view.php';
require_once __DIR__ . '/../src/auth.php';

requireLogin();
requireRole('admin');

render_header('Audit Log', 'page-admin-audit');
?>
  <section>
    <h2>Audit Log</h2>
    <p class="muted">Track key actions across the system.</p>
  </section>
<?php render_footer(); ?>



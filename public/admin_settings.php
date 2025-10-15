<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/view.php';
require_once __DIR__ . '/../src/auth.php';

requireLogin();
requireRole('admin');

render_header('Settings', 'page-admin-settings');
?>
  <section>
    <h2>Platform Settings</h2>
    <p class="muted">Branding, email templates, and teleconsult provider config.</p>
  </section>
<?php render_footer(); ?>



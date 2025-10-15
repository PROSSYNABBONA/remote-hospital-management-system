<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/view.php';
require_once __DIR__ . '/../src/auth.php';

requireLogin();
requireRole('admin');

render_header('Users', 'page-admin-users');
?>
  <section>
    <h2>User Management</h2>
    <p class="muted">Approve doctors and manage roles.</p>
    <table class="mt-2">
      <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Actions</th></tr></thead>
      <tbody>
        <tr><td class="muted" colspan="4">Coming soon.</td></tr>
      </tbody>
    </table>
  </section>
<?php render_footer(); ?>



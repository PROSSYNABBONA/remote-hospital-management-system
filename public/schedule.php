<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/view.php';
require_once __DIR__ . '/../src/auth.php';

requireLogin();
requireRole('doctor');

require_once __DIR__ . '/../src/db.php';

$user = currentUser();
$info = null; $errors = [];

// Simple availability: store as notes in medical_records for demo, or use a dedicated table; here we'll list upcoming appointments
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Placeholder for adding custom time slots in future
  $info = 'Coming soon: custom availability slots.';
}

$apps = db()->prepare("SELECT a.id, a.scheduled_at, a.status, p.name AS patient_name FROM appointments a JOIN users p ON a.patient_id=p.id WHERE a.doctor_id = ? ORDER BY a.scheduled_at ASC LIMIT 20");
$apps->execute([(int)$user['id']]);
$rows = $apps->fetchAll();

render_header('Schedule', 'page-schedule');
?>
  <section>
    <h2>Schedule</h2>
    <p class="muted">Upcoming appointments. A custom availability calendar can be added here.</p>
    <?php if ($info): ?><div class="alert alert-success"><?= htmlspecialchars($info) ?></div><?php endif; ?>

    <table class="mt-1">
      <thead><tr><th>When</th><th>Patient</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($rows as $a): ?>
          <tr>
            <td><?= htmlspecialchars($a['scheduled_at']) ?></td>
            <td><?= htmlspecialchars($a['patient_name']) ?></td>
            <td><?= htmlspecialchars($a['status']) ?></td>
            <td><a class="btn" href="<?= htmlspecialchars(baseUrl()) ?>/appointments.php">Manage</a></td>
          </tr>
        <?php endforeach; if (!$rows): ?>
          <tr><td class="muted" colspan="4">No upcoming appointments.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </section>
<?php render_footer(); ?>



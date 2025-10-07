<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/view.php';
require_once __DIR__ . '/../src/auth.php';

requireLogin();
$user = currentUser();

// Simple metrics
require_once __DIR__ . '/../src/db.php';
$metrics = [
  'upcoming' => 0,
  'pending' => 0,
  'completed' => 0,
  'records' => 0,
];
if ($user['role'] === 'doctor') {
  $stmt = db()->prepare("SELECT SUM(status='confirmed') AS confirmed, SUM(status='pending') AS pending, SUM(status='completed') AS completed FROM appointments WHERE doctor_id = ?");
  $stmt->execute([(int)$user['id']]);
  $row = $stmt->fetch() ?: [];
  $metrics['pending'] = (int)($row['pending'] ?? 0);
  $metrics['completed'] = (int)($row['completed'] ?? 0);
  $metrics['upcoming'] = $metrics['pending'] + (int)($row['confirmed'] ?? 0);
  $stmt = db()->prepare('SELECT COUNT(*) AS c FROM medical_records WHERE doctor_id = ?');
  $stmt->execute([(int)$user['id']]);
  $metrics['records'] = (int)($stmt->fetch()['c'] ?? 0);
} else {
  $stmt = db()->prepare("SELECT SUM(status='confirmed') AS confirmed, SUM(status='pending') AS pending, SUM(status='completed') AS completed FROM appointments WHERE patient_id = ?");
  $stmt->execute([(int)$user['id']]);
  $row = $stmt->fetch() ?: [];
  $metrics['pending'] = (int)($row['pending'] ?? 0);
  $metrics['completed'] = (int)($row['completed'] ?? 0);
  $metrics['upcoming'] = $metrics['pending'] + (int)($row['confirmed'] ?? 0);
  $stmt = db()->prepare('SELECT COUNT(*) AS c FROM medical_records WHERE patient_id = ?');
  $stmt->execute([(int)$user['id']]);
  $metrics['records'] = (int)($stmt->fetch()['c'] ?? 0);
}

render_header('Dashboard', 'page-dashboard');
?>
  <h2>Dashboard</h2>
  <p class="muted">Welcome, <?= htmlspecialchars($user['name']) ?> (<?= htmlspecialchars($user['role']) ?>)</p>

  <div class="flex mt-2">
    <a class="btn" href="<?= htmlspecialchars(baseUrl()) ?>/appointments.php">Manage Appointments</a>
    <a class="btn btn-secondary" href="<?= htmlspecialchars(baseUrl()) ?>/records.php">Medical Records</a>
  </div>

  <div class="mt-2">
    <table>
      <thead><tr><th>Metric</th><th>Count</th></tr></thead>
      <tbody>
        <tr><td>Upcoming/Pending Appointments</td><td><?= (int)$metrics['upcoming'] ?></td></tr>
        <tr><td>Completed Appointments</td><td><?= (int)$metrics['completed'] ?></td></tr>
        <tr><td><?= $user['role'] === 'doctor' ? 'Records Authored' : 'Your Records' ?></td><td><?= (int)$metrics['records'] ?></td></tr>
      </tbody>
    </table>
  </div>

<?php render_footer(); ?>



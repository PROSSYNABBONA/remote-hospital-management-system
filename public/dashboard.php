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
  <p class="muted" style="font-weight:700; color:#0f172a">Welcome, <?= htmlspecialchars($user['name']) ?> (<?= htmlspecialchars($user['role']) ?>)</p>

  <div class="flex mt-2">
    <a class="btn" href="<?= htmlspecialchars(baseUrl()) ?>/appointments.php">Manage Appointments</a>
    <a class="btn btn-secondary" href="<?= htmlspecialchars(baseUrl()) ?>/records.php">Medical Records</a>
  </div>
  <div class="cards mt-2">
    <div class="card"><div class="label">Upcoming/Pending</div><div class="value"><?= (int)$metrics['upcoming'] ?></div></div>
    <div class="card"><div class="label">Completed</div><div class="value"><?= (int)$metrics['completed'] ?></div></div>
    <div class="card"><div class="label"><?= $user['role'] === 'doctor' ? 'Records Authored' : 'Your Records' ?></div><div class="value"><?= (int)$metrics['records'] ?></div></div>
  </div>

  <?php if ($user['role'] === 'doctor'): ?>
    <?php
      // Upcoming appointments (next 5)
      $upStmt = db()->prepare("SELECT a.id, a.scheduled_at, a.status, p.name AS patient_name FROM appointments a JOIN users p ON a.patient_id = p.id WHERE a.doctor_id = ? AND a.status IN ('pending','confirmed') ORDER BY a.scheduled_at ASC LIMIT 5");
      $upStmt->execute([(int)$user['id']]);
      $upcoming = $upStmt->fetchAll();

      // Unassigned requests (next 5)
      $unStmt = db()->prepare("SELECT a.id, a.scheduled_at, u.name AS patient_name FROM appointments a JOIN users u ON a.patient_id = u.id WHERE a.doctor_id IS NULL AND a.status = 'pending' ORDER BY a.scheduled_at ASC LIMIT 5");
      $unStmt->execute();
      $unassigned = $unStmt->fetchAll();
    ?>

    <div class="flex mt-2">
      <a class="btn" href="<?= htmlspecialchars(baseUrl()) ?>/patients.php">Patients</a>
      <a class="btn" href="<?= htmlspecialchars(baseUrl()) ?>/doctor_messages.php">Messages</a>
      <a class="btn" href="<?= htmlspecialchars(baseUrl()) ?>/appointments.php">Appointments</a>
      <a class="btn btn-secondary" href="<?= htmlspecialchars(baseUrl()) ?>/records.php">Records</a>
    </div>

    <h3 class="mt-2">Upcoming Appointments</h3>
    <table class="mt-1">
      <thead>
        <tr><th>When</th><th>Patient</th><th>Status</th></tr>
      </thead>
      <tbody>
        <?php if (!$upcoming): ?>
          <tr><td class="muted" colspan="3">No upcoming appointments.</td></tr>
        <?php else: foreach ($upcoming as $a): ?>
          <tr>
            <td><?= htmlspecialchars($a['scheduled_at']) ?></td>
            <td><?= htmlspecialchars($a['patient_name']) ?></td>
            <td><?= htmlspecialchars($a['status']) ?></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>

    <h3 class="mt-2">Unassigned Requests</h3>
    <table class="mt-1">
      <thead>
        <tr><th>When</th><th>Patient</th><th>Action</th></tr>
      </thead>
      <tbody>
        <?php if (!$unassigned): ?>
          <tr><td class="muted" colspan="3">No unassigned requests.</td></tr>
        <?php else: foreach ($unassigned as $r): ?>
          <tr>
            <td><?= htmlspecialchars($r['scheduled_at']) ?></td>
            <td><?= htmlspecialchars($r['patient_name']) ?></td>
            <td><a class="btn" href="<?= htmlspecialchars(baseUrl()) ?>/appointments.php">Review</a></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>

    <p class="callout mt-2">Tip: Set a meeting link on an appointment to enable the Join button for both you and the patient.</p>
  <?php else: // patient dashboard extras ?>
    <?php
      // Upcoming appointments for patient
      $pa = db()->prepare("SELECT a.*, d.name AS doctor_name FROM appointments a LEFT JOIN users d ON a.doctor_id=d.id WHERE a.patient_id = ? ORDER BY a.scheduled_at ASC LIMIT 5");
      $pa->execute([(int)$user['id']]);
      $up = $pa->fetchAll();

      // Recent records for patient
      $pr = db()->prepare("SELECT r.*, d.name AS doctor_name FROM medical_records r LEFT JOIN users d ON r.doctor_id=d.id WHERE r.patient_id = ? ORDER BY r.recorded_at DESC LIMIT 5");
      $pr->execute([(int)$user['id']]);
      $rec = $pr->fetchAll();
    ?>
    <h3 class="mt-2">Upcoming Appointments</h3>
    <table class="mt-1">
      <thead><tr><th>When</th><th>Doctor</th><th>Status</th><th>Teleconsult</th></tr></thead>
      <tbody>
        <?php foreach ($up as $a): ?>
          <tr>
            <td><?= htmlspecialchars($a['scheduled_at']) ?></td>
            <td><?= htmlspecialchars($a['doctor_name'] ?? 'Unassigned') ?></td>
            <td><?= htmlspecialchars($a['status']) ?></td>
            <td><?php if (!empty($a['meeting_url'])): ?><a class="btn btn-secondary" target="_blank" href="<?= htmlspecialchars($a['meeting_url']) ?>">Join</a><?php else: ?><span class="muted">—</span><?php endif; ?></td>
          </tr>
        <?php endforeach; if (!$up): ?>
          <tr><td class="muted" colspan="4">No upcoming appointments.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>

    <h3 class="mt-2">Recent Records</h3>
    <table class="mt-1">
      <thead><tr><th>When</th><th>Doctor</th><th>Diagnosis</th><th>Medications</th></tr></thead>
      <tbody>
        <?php foreach ($rec as $r): ?>
          <tr>
            <td><?= htmlspecialchars($r['recorded_at']) ?></td>
            <td><?= htmlspecialchars($r['doctor_name'] ?? 'Unknown') ?></td>
            <td><?= htmlspecialchars($r['diagnosis'] ?? '') ?></td>
            <td><?= nl2br(htmlspecialchars($r['medications'] ?? '')) ?></td>
          </tr>
        <?php endforeach; if (!$rec): ?>
          <tr><td class="muted" colspan="4">No records yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  <?php endif; ?>

<?php render_footer(); ?>



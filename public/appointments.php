<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/view.php';
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/csrf.php';
require_once __DIR__ . '/../src/db.php';

requireLogin();
$user = currentUser();

$errors = [];
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
    $errors[] = 'Invalid CSRF token';
  } else {
    // Patient creates appointment
    if (isset($_POST['action']) && $_POST['action'] === 'create' && $user['role'] === 'patient') {
      $scheduled_at = trim($_POST['scheduled_at'] ?? '');
      $reason = trim($_POST['reason'] ?? '');
      if ($scheduled_at === '') {
        $errors[] = 'Date/time is required';
      } else {
        $stmt = db()->prepare('INSERT INTO appointments (patient_id, scheduled_at, reason) VALUES (?, ?, ?)');
        $stmt->execute([(int)$user['id'], $scheduled_at, $reason]);
        $success = 'Appointment requested';
      }
    }
    // Doctor manages appointment: assign/confirm/complete/cancel, set meeting link
    if ($user['role'] === 'doctor' && isset($_POST['appt_id'])) {
      $apptId = (int)$_POST['appt_id'];
      $action = $_POST['action'] ?? '';
      if ($action === 'assign') {
        $stmt = db()->prepare("UPDATE appointments SET doctor_id = ?, status = 'confirmed' WHERE id = ?");
        $stmt->execute([(int)$user['id'], $apptId]);
        $success = 'Appointment assigned and confirmed';
      } elseif ($action === 'complete') {
        $stmt = db()->prepare("UPDATE appointments SET status = 'completed' WHERE id = ? AND doctor_id = ?");
        $stmt->execute([$apptId, (int)$user['id']]);
        $success = 'Appointment completed';
      } elseif ($action === 'cancel') {
        $stmt = db()->prepare("UPDATE appointments SET status = 'cancelled' WHERE id = ? AND (doctor_id = ? OR doctor_id IS NULL)");
        $stmt->execute([$apptId, (int)$user['id']]);
        $success = 'Appointment cancelled';
      } elseif ($action === 'set_meeting') {
        $meeting = trim($_POST['meeting_url'] ?? '');
        if ($meeting === '') {
          $errors[] = 'Meeting URL is required';
        } else {
          $stmt = db()->prepare('UPDATE appointments SET meeting_url = ? WHERE id = ? AND (doctor_id = ? OR doctor_id IS NULL)');
          $stmt->execute([$meeting, $apptId, (int)$user['id']]);
          $success = 'Meeting link saved';
        }
      }
    }
  }
}

if ($user['role'] === 'doctor') {
  $stmt = db()->prepare('SELECT a.*, p.name AS patient_name FROM appointments a JOIN users p ON a.patient_id = p.id WHERE (a.doctor_id = ? OR a.doctor_id IS NULL) ORDER BY a.scheduled_at DESC');
  $stmt->execute([(int)$user['id']]);
  $appointments = $stmt->fetchAll();
} else {
  $stmt = db()->prepare('SELECT a.*, d.name AS doctor_name FROM appointments a LEFT JOIN users d ON a.doctor_id = d.id WHERE a.patient_id = ? ORDER BY a.scheduled_at DESC');
  $stmt->execute([(int)$user['id']]);
  $appointments = $stmt->fetchAll();
}

render_header('Appointments', 'page-appointments');
?>
  <h2>Appointments</h2>

  <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
  <?php if ($errors): ?>
    <div class="alert alert-danger">
      <ul><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
    </div>
  <?php endif; ?>

<?php if ($user['role'] === 'patient'): ?>
    <h3 class="mt-2">Request Appointment</h3>
    <form method="post" class="mt-1">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">
      <input type="hidden" name="action" value="create">
      <label>Date & Time
        <input type="datetime-local" name="scheduled_at" required>
      </label>
      <label>Reason
        <textarea name="reason" rows="3"></textarea>
      </label>
      <button class="btn" type="submit">Submit</button>
    </form>
  <?php endif; ?>

  <h3 class="mt-2">Your Appointments</h3>
  <div class="legend mt-1">
    <div class="item"><span class="badge badge-pending">pending</span> Pending</div>
    <div class="item"><span class="badge badge-confirmed">confirmed</span> Confirmed</div>
    <div class="item"><span class="badge badge-completed">completed</span> Completed</div>
    <div class="item"><span class="badge badge-cancelled">cancelled</span> Cancelled</div>
  </div>
  <table class="mt-1">
    <thead>
      <tr>
        <th>When</th>
        <th>With</th>
        <th>Status</th>
        <th>Teleconsult</th>
        <?php if ($user['role'] === 'doctor'): ?><th>Actions</th><?php endif; ?>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($appointments as $a): ?>
        <tr>
          <td><?= htmlspecialchars($a['scheduled_at']) ?></td>
          <td>
            <?php if ($user['role'] === 'doctor'): ?>
              <?= htmlspecialchars($a['patient_name'] ?? 'Unknown') ?>
            <?php else: ?>
              <?= htmlspecialchars($a['doctor_name'] ?? 'Unassigned') ?>
            <?php endif; ?>
          </td>
          <td>
            <?php $status = $a['status'] ?? 'pending'; $cls = 'badge'; if ($status==='pending') $cls.=' badge-pending'; elseif ($status==='confirmed') $cls.=' badge-confirmed'; elseif ($status==='completed') $cls.=' badge-completed'; elseif ($status==='cancelled') $cls.=' badge-cancelled'; ?>
            <span class="<?= $cls ?>"><?= htmlspecialchars($status) ?></span>
          </td>
          <td>
            <?php if (!empty($a['meeting_url'])): ?>
              <a class="btn btn-secondary" target="_blank" href="<?= htmlspecialchars($a['meeting_url']) ?>">Join</a>
            <?php else: ?>
              <span class="muted">No link</span>
            <?php endif; ?>
          </td>
          <?php if ($user['role'] === 'doctor'): ?>
            <td>
              <form method="post" class="flex" style="gap:.5rem;">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">
                <input type="hidden" name="appt_id" value="<?= (int)$a['id'] ?>">
                <?php if (empty($a['doctor_id'])): ?>
                  <button class="btn" name="action" value="assign">Assign</button>
                <?php endif; ?>
                <?php if (($a['status'] ?? '') !== 'completed' && ($a['status'] ?? '') !== 'cancelled'): ?>
                  <button class="btn" name="action" value="complete" data-confirm="Mark as completed?">Complete</button>
                  <button class="btn btn-danger" name="action" value="cancel" data-confirm="Cancel this appointment?">Cancel</button>
                <?php endif; ?>
              </form>
              <form method="post" class="mt-1">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">
                <input type="hidden" name="appt_id" value="<?= (int)$a['id'] ?>">
                <input type="hidden" name="action" value="set_meeting">
                <label class="muted">Meeting URL
                  <input id="meeting-<?= (int)$a['id'] ?>" type="url" name="meeting_url" placeholder="https://meet.jit.si/your-room" value="<?= htmlspecialchars($a['meeting_url'] ?? '') ?>">
                </label>
                <div class="flex">
                  <button class="btn btn-secondary" type="submit">Save Link</button>
                  <button type="button" class="btn btn-ghost" data-copy="#meeting-<?= (int)$a['id'] ?>" data-label="Copy">Copy</button>
                </div>
              </form>
            </td>
          <?php endif; ?>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

<?php render_footer(); ?>



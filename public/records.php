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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user['role'] === 'doctor') {
  if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
    $errors[] = 'Invalid CSRF token';
  } else {
    $patient_id = (int)($_POST['patient_id'] ?? 0);
    $note = trim($_POST['note'] ?? '');
    $diagnosis = trim($_POST['diagnosis'] ?? '');
    $medications = trim($_POST['medications'] ?? '');
    $vitals = trim($_POST['vitals'] ?? '');
    if ($patient_id <= 0 || $note === '') {
      $errors[] = 'Patient and note are required';
    } else {
      $stmt = db()->prepare('INSERT INTO medical_records (patient_id, doctor_id, note, diagnosis, medications, vitals) VALUES (?, ?, ?, ?, ?, ?)');
      $stmt->execute([$patient_id, (int)$user['id'], $note, $diagnosis !== '' ? $diagnosis : null, $medications !== '' ? $medications : null, $vitals !== '' ? $vitals : null]);
      $success = 'Record added';
    }
  }
}

if ($user['role'] === 'doctor') {
  $patients = db()->query("SELECT id, name FROM users WHERE role='patient' ORDER BY name")->fetchAll();
  $prefPatientId = isset($_GET['patient_id']) ? (int)$_GET['patient_id'] : 0;
  $records = db()->prepare('SELECT r.*, p.name AS patient_name FROM medical_records r JOIN users p ON r.patient_id = p.id WHERE r.doctor_id = ? ORDER BY r.recorded_at DESC');
  $records->execute([(int)$user['id']]);
  $rows = $records->fetchAll();
} else {
  $records = db()->prepare('SELECT r.*, d.name AS doctor_name FROM medical_records r LEFT JOIN users d ON r.doctor_id = d.id WHERE r.patient_id = ? ORDER BY r.recorded_at DESC');
  $records->execute([(int)$user['id']]);
  $rows = $records->fetchAll();
}

render_header('Medical Records', 'page-records');
?>
  <h2>Medical Records</h2>
  <p class="muted">Doctors can add diagnosis, vitals, and medications. Patients see their records below.</p>

  <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
  <?php if ($errors): ?>
    <div class="alert alert-danger">
      <ul><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
    </div>
  <?php endif; ?>

  <?php if ($user['role'] === 'doctor'): ?>
    <h3 class="mt-2">Add Record</h3>
    <form method="post" class="mt-1">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">
      <label>Patient
        <select name="patient_id" required>
          <option value="">Select patient</option>
          <?php foreach ($patients as $p): ?>
            <option value="<?= (int)$p['id'] ?>"<?= $prefPatientId === (int)$p['id'] ? ' selected' : '' ?>><?= htmlspecialchars($p['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Diagnosis
        <input type="text" name="diagnosis" placeholder="e.g., Hypertension">
      </label>
      <label>Vitals
        <input type="text" name="vitals" placeholder="e.g., BP 130/85, HR 76, Temp 36.8°C">
      </label>
      <label>Medications
        <textarea name="medications" rows="3" placeholder="e.g., Lisinopril 10mg daily"></textarea>
      </label>
      <label>Note
        <textarea name="note" rows="4" required></textarea>
      </label>
      <button class="btn" type="submit">Save</button>
    </form>
  <?php endif; ?>

  <h3 class="mt-2">Records</h3>
  <table class="mt-1">
    <thead>
      <tr>
        <th>When</th>
        <th>Diagnosis</th>
        <th>Vitals</th>
        <th>Medications</th>
        <th>Notes</th>
        <th>By</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?= htmlspecialchars($r['recorded_at']) ?></td>
          <td><?= htmlspecialchars($r['diagnosis'] ?? '') ?></td>
          <td><?= htmlspecialchars($r['vitals'] ?? '') ?></td>
          <td><?= nl2br(htmlspecialchars($r['medications'] ?? '')) ?></td>
          <td><?= nl2br(htmlspecialchars($r['note'])) ?></td>
          <td>
            <?php if ($user['role'] === 'doctor'): ?>
              <?= htmlspecialchars($r['patient_name'] ?? 'Unknown') ?>
            <?php else: ?>
              <?= htmlspecialchars($r['doctor_name'] ?? 'Unknown') ?>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

<?php render_footer(); ?>



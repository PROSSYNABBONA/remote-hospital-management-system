<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/view.php';
require_once __DIR__ . '/../src/auth.php';

requireLogin();
requireRole('patient');

require_once __DIR__ . '/../src/db.php';

$user = currentUser();
$stmt = db()->prepare("SELECT r.medications, r.recorded_at, d.name AS doctor_name FROM medical_records r LEFT JOIN users d ON r.doctor_id=d.id WHERE r.patient_id = ? AND r.medications IS NOT NULL AND r.medications <> '' ORDER BY r.recorded_at DESC");
$stmt->execute([(int)$user['id']]);
$rows = $stmt->fetchAll();

render_header('Prescriptions', 'page-prescriptions');
?>
  <section>
    <h2>Your Prescriptions</h2>
    <p class="muted">Medications recorded by your doctors.</p>
    <table class="mt-2">
      <thead><tr><th>Date</th><th>Medications</th><th>Doctor</th></tr></thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td><?= htmlspecialchars($r['recorded_at']) ?></td>
            <td><?= nl2br(htmlspecialchars($r['medications'])) ?></td>
            <td><?= htmlspecialchars($r['doctor_name'] ?? 'Unknown') ?></td>
          </tr>
        <?php endforeach; if (!$rows): ?>
          <tr><td class="muted" colspan="3">No prescriptions yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </section>
<?php render_footer(); ?>



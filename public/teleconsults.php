<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/view.php';
require_once __DIR__ . '/../src/auth.php';

requireLogin();
requireRole('patient');

require_once __DIR__ . '/../src/db.php';

$user = currentUser();

$stmt = db()->prepare("SELECT a.*, d.name AS doctor_name FROM appointments a LEFT JOIN users d ON a.doctor_id=d.id WHERE a.patient_id = ? ORDER BY a.scheduled_at DESC LIMIT 20");
$stmt->execute([(int)$user['id']]);
$rows = $stmt->fetchAll();

render_header('Teleconsults', 'page-teleconsults');
?>
  <section>
    <h2>Teleconsultations</h2>
    <table class="mt-1">
      <thead><tr><th>When</th><th>Doctor</th><th>Status</th><th>Meeting</th></tr></thead>
      <tbody>
        <?php foreach ($rows as $a): ?>
          <tr>
            <td><?= htmlspecialchars($a['scheduled_at']) ?></td>
            <td><?= htmlspecialchars($a['doctor_name'] ?? 'Unassigned') ?></td>
            <td><?= htmlspecialchars($a['status']) ?></td>
            <td><?php if (!empty($a['meeting_url'])): ?><a class="btn btn-secondary" target="_blank" href="<?= htmlspecialchars($a['meeting_url']) ?>">Join</a><?php else: ?><span class="muted">No link</span><?php endif; ?></td>
          </tr>
        <?php endforeach; if (!$rows): ?>
          <tr><td class="muted" colspan="4">No teleconsults yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </section>
<?php render_footer(); ?>



<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/view.php';
require_once __DIR__ . '/../src/auth.php';

requireLogin();
requireRole('doctor');

require_once __DIR__ . '/../src/db.php';

$user = currentUser();

// Overall counts
$totalsStmt = db()->prepare("SELECT 
  COUNT(*) AS total,
  SUM(status='pending') AS pending,
  SUM(status='confirmed') AS confirmed,
  SUM(status='completed') AS completed,
  SUM(status='cancelled') AS cancelled
FROM appointments WHERE doctor_id = ?");
$totalsStmt->execute([(int)$user['id']]);
$totals = $totalsStmt->fetch() ?: ['total'=>0,'pending'=>0,'confirmed'=>0,'completed'=>0,'cancelled'=>0];

// Activity last 14 days by date
$activityStmt = db()->prepare("SELECT DATE(scheduled_at) AS d,
  SUM(status='pending') AS pending,
  SUM(status='confirmed') AS confirmed,
  SUM(status='completed') AS completed,
  SUM(status='cancelled') AS cancelled
FROM appointments 
WHERE doctor_id = ? AND scheduled_at >= DATE_SUB(CURDATE(), INTERVAL 14 DAY)
GROUP BY DATE(scheduled_at)
ORDER BY d DESC");
$activityStmt->execute([(int)$user['id']]);
$activity = $activityStmt->fetchAll();
$labels = []; $pSeries = []; $cSeries = []; $doneSeries = []; $xSeries = [];
foreach (array_reverse($activity) as $r) { // chronological
  $labels[] = $r['d'];
  $pSeries[] = (int)$r['pending'];
  $cSeries[] = (int)$r['confirmed'];
  $doneSeries[] = (int)$r['completed'];
  $xSeries[] = (int)$r['cancelled'];
}

// Top patients by appointment count
$topStmt = db()->prepare("SELECT u.name, COUNT(*) AS visits 
FROM appointments a JOIN users u ON a.patient_id=u.id 
WHERE a.doctor_id = ?
GROUP BY a.patient_id 
ORDER BY visits DESC, u.name ASC 
LIMIT 5");
$topStmt->execute([(int)$user['id']]);
$topPatients = $topStmt->fetchAll();

// Records authored last 30 days
$recStmt = db()->prepare("SELECT COUNT(*) AS c FROM medical_records WHERE doctor_id = ? AND recorded_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)");
$recStmt->execute([(int)$user['id']]);
$recentRecords = (int)($recStmt->fetch()['c'] ?? 0);

render_header('Analytics', 'page-analytics');
?>
  <section class="mt-2">
    <h3 class="h-underline">Charts</h3>
    <div class="cards mt-1">
      <div class="card"><canvas id="statusChart" height="160"></canvas></div>
      <div class="card"><canvas id="activityChart" height="160"></canvas></div>
    </div>
  </section>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    (function(){
      const statusCtx = document.getElementById('statusChart');
      if (statusCtx) {
        new Chart(statusCtx, {
          type: 'doughnut',
          data: {
            labels: ['Pending','Confirmed','Completed','Cancelled'],
            datasets: [{
              data: [<?= (int)$totals['pending'] ?>, <?= (int)$totals['confirmed'] ?>, <?= (int)$totals['completed'] ?>, <?= (int)$totals['cancelled'] ?>],
              backgroundColor: ['#fde68a','#93c5fd','#86efac','#fecaca']
            }]
          },
          options: { plugins: { legend: { position: 'bottom' } } }
        });
      }
      const activityCtx = document.getElementById('activityChart');
      if (activityCtx) {
        new Chart(activityCtx, {
          type: 'line',
          data: {
            labels: <?= json_encode($labels) ?>,
            datasets: [
              { label: 'Pending', data: <?= json_encode($pSeries) ?>, borderColor: '#f59e0b', backgroundColor: 'rgba(245,158,11,.2)', tension:.3 },
              { label: 'Confirmed', data: <?= json_encode($cSeries) ?>, borderColor: '#3b82f6', backgroundColor: 'rgba(59,130,246,.2)', tension:.3 },
              { label: 'Completed', data: <?= json_encode($doneSeries) ?>, borderColor: '#22c55e', backgroundColor: 'rgba(34,197,94,.2)', tension:.3 },
              { label: 'Cancelled', data: <?= json_encode($xSeries) ?>, borderColor: '#ef4444', backgroundColor: 'rgba(239,68,68,.2)', tension:.3 }
            ]
          },
          options: {
            scales: { y: { beginAtZero: true, ticks: { precision:0 } } },
            plugins: { legend: { position: 'bottom' } }
          }
        });
      }
    })();
  </script>
  <section>
    <h2>Analytics</h2>
    <div class="cards mt-2">
      <div class="card"><div class="label">Total Appointments</div><div class="value"><?= (int)$totals['total'] ?></div></div>
      <div class="card"><div class="label">Pending</div><div class="value"><?= (int)$totals['pending'] ?></div></div>
      <div class="card"><div class="label">Confirmed</div><div class="value"><?= (int)$totals['confirmed'] ?></div></div>
      <div class="card"><div class="label">Completed</div><div class="value"><?= (int)$totals['completed'] ?></div></div>
      <div class="card"><div class="label">Cancelled</div><div class="value"><?= (int)$totals['cancelled'] ?></div></div>
      <div class="card"><div class="label">Records (30 days)</div><div class="value"><?= (int)$recentRecords ?></div></div>
    </div>

    <h3 class="mt-2">Activity (last 14 days)</h3>
    <table class="mt-1">
      <thead><tr><th>Date</th><th>Pending</th><th>Confirmed</th><th>Completed</th><th>Cancelled</th></tr></thead>
      <tbody>
        <?php foreach ($activity as $r): ?>
          <tr>
            <td><?= htmlspecialchars($r['d']) ?></td>
            <td><?= (int)$r['pending'] ?></td>
            <td><?= (int)$r['confirmed'] ?></td>
            <td><?= (int)$r['completed'] ?></td>
            <td><?= (int)$r['cancelled'] ?></td>
          </tr>
        <?php endforeach; if (!$activity): ?>
          <tr><td class="muted" colspan="5">No recent activity.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>

    <h3 class="mt-2">Top Patients</h3>
    <table class="mt-1">
      <thead><tr><th>Patient</th><th>Visits</th></tr></thead>
      <tbody>
        <?php foreach ($topPatients as $tp): ?>
          <tr>
            <td><?= htmlspecialchars($tp['name']) ?></td>
            <td><?= (int)$tp['visits'] ?></td>
          </tr>
        <?php endforeach; if (!$topPatients): ?>
          <tr><td class="muted" colspan="2">No data yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </section>
<?php render_footer(); ?>



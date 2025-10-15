<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/view.php';
require_once __DIR__ . '/../src/auth.php';

requireLogin();
requireRole('patient');

require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/config.php';

$user = currentUser();
$currency = env('CURRENCY', 'UGX');
$decimals = ($currency === 'UGX') ? 0 : 2;
$fee = (float)env('APPT_FEE', $currency === 'UGX' ? '50000' : '50'); // flat fee per completed appointment

// Completed appointments for this patient
$stmt = db()->prepare("SELECT a.scheduled_at, a.status, d.name AS doctor_name FROM appointments a LEFT JOIN users d ON a.doctor_id=d.id WHERE a.patient_id = ? AND a.status='completed' ORDER BY a.scheduled_at DESC");
$stmt->execute([(int)$user['id']]);
$rows = $stmt->fetchAll();

$subtotal = count($rows) * $fee;
$taxRate = (float)env('TAX_RATE', '0'); // e.g., 0.18 for 18%
$tax = $subtotal * $taxRate;
$total = $subtotal + $tax;

render_header('Billing', 'page-billing');
?>
  <section>
    <h2>Billing</h2>
    <p class="muted">Completed visits and estimated charges (flat fee <?= htmlspecialchars($currency) ?> <?= number_format($fee, $decimals) ?> per visit<?= $taxRate > 0 ? ", tax " . ($taxRate*100) . "%" : '' ?>).</p>

    <table class="mt-2">
      <thead><tr><th>Date</th><th>Doctor</th><th>Status</th><th>Amount (<?= htmlspecialchars($currency) ?>)</th></tr></thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td><?= htmlspecialchars($r['scheduled_at']) ?></td>
            <td><?= htmlspecialchars($r['doctor_name'] ?? 'Unknown') ?></td>
            <td><?= htmlspecialchars($r['status']) ?></td>
            <td><?= number_format($fee, $decimals) ?></td>
          </tr>
        <?php endforeach; if (!$rows): ?>
          <tr><td class="muted" colspan="4">No completed appointments yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>

    <div class="cards mt-2" style="max-width:640px">
      <div class="card"><div class="label">Subtotal</div><div class="value"><?= htmlspecialchars($currency) ?> <?= number_format($subtotal, $decimals) ?></div></div>
      <div class="card"><div class="label">Tax</div><div class="value"><?= htmlspecialchars($currency) ?> <?= number_format($tax, $decimals) ?></div></div>
      <div class="card"><div class="label">Total</div><div class="value"><?= htmlspecialchars($currency) ?> <?= number_format($total, $decimals) ?></div></div>
    </div>

    <p class="callout mt-2">Payments are not enabled yet. To enable online payments, we can integrate a provider (e.g., Stripe, Flutterwave) and generate invoices.</p>
  </section>
<?php render_footer(); ?>



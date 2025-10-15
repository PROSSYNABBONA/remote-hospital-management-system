<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/view.php';
require_once __DIR__ . '/../src/auth.php';

requireLogin();
requireRole('doctor');

require_once __DIR__ . '/../src/db.php';

$user = currentUser();
$info = null; $errors = [];

// Load patient list to target messages
$plist = db()->prepare("SELECT DISTINCT u.id, u.name FROM appointments a JOIN users u ON a.patient_id = u.id WHERE a.doctor_id = ? ORDER BY u.name");
$plist->execute([(int)$user['id']]);
$patients = $plist->fetchAll();
$targetId = isset($_GET['patient_id']) ? (int)$_GET['patient_id'] : ((isset($patients[0]['id'])) ? (int)$patients[0]['id'] : 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $targetId = (int)($_POST['patient_id'] ?? 0);
  $body = trim($_POST['body'] ?? '');
  if ($targetId <= 0) { $errors[] = 'Select a patient'; }
  if ($body === '') { $errors[] = 'Message is required'; }
  if (!$errors) {
    $ins = db()->prepare('INSERT INTO messages (sender_id, recipient_id, body) VALUES (?, ?, ?)');
    $ins->execute([(int)$user['id'], $targetId, $body]);
    $info = 'Message sent';
  }
}

// Fetch conversation (last 20)
$msgs = [];
if ($targetId > 0) {
  $conv = db()->prepare('SELECT m.*, s.name AS sender_name FROM messages m JOIN users s ON m.sender_id = s.id WHERE (sender_id = ? AND recipient_id = ?) OR (sender_id = ? AND recipient_id = ?) ORDER BY created_at DESC LIMIT 20');
  $conv->execute([(int)$user['id'], $targetId, $targetId, (int)$user['id']]);
  $msgs = $conv->fetchAll();
}

render_header('Messages', 'page-doctor-messages');
?>
  <section>
    <h2>Messages</h2>
    <p class="muted">Communicate with your patients securely.</p>
    <?php if ($info): ?><div class="alert alert-success"><?= htmlspecialchars($info) ?></div><?php endif; ?>
    <?php if ($errors): ?><div class="alert alert-danger"><ul><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>

    <form method="post" class="card mt-1">
      <label>Patient
        <select name="patient_id" required>
          <option value="">Select patient</option>
          <?php foreach ($patients as $p): ?>
            <option value="<?= (int)$p['id'] ?>"<?= $targetId === (int)$p['id'] ? ' selected' : '' ?>><?= htmlspecialchars($p['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Message
        <textarea name="body" rows="3" required></textarea>
      </label>
      <button class="btn" type="submit">Send</button>
    </form>

    <?php if ($targetId > 0): ?>
      <h3 class="mt-2">Recent</h3>
      <table class="mt-1" data-convo-peer="<?= (int)$targetId ?>">
        <thead><tr><th>When</th><th>From</th><th>Message</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach ($msgs as $m): ?>
            <tr>
              <td><?= htmlspecialchars($m['created_at']) ?></td>
              <td><?= htmlspecialchars($m['sender_name']) ?></td>
              <td><?= nl2br(htmlspecialchars($m['body'])) ?></td>
              <td><button class="btn btn-ghost" data-view-msg="<?= (int)$m['id'] ?>" type="button">View</button></td>
            </tr>
          <?php endforeach; if (!$msgs): ?>
            <tr><td class="muted" colspan="4">No messages yet.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </section>
  <div class="modal" id="msgModal" aria-modal="true" role="dialog">
    <div class="panel">
      <div class="flex"><h3 class="right">Message</h3><button class="btn btn-ghost right" type="button" data-close-modal>Close</button></div>
      <div id="msgBody" class="mt-1"></div>
    </div>
  </div>
<?php render_footer(); ?>



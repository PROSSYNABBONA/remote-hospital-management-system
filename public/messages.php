<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/view.php';
require_once __DIR__ . '/../src/auth.php';

requireLogin();
requireRole('patient');

require_once __DIR__ . '/../src/db.php';

$user = currentUser();
$info = null; $errors = [];

// Find patient's doctor from latest appointment if assigned
$docStmt = db()->prepare("SELECT d.id, d.name FROM appointments a JOIN users d ON a.doctor_id = d.id WHERE a.patient_id = ? AND a.doctor_id IS NOT NULL ORDER BY a.scheduled_at DESC LIMIT 1");
$docStmt->execute([(int)$user['id']]);
$doctor = $docStmt->fetch() ?: null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $body = trim($_POST['body'] ?? '');
  if ($body === '') {
    $errors[] = 'Message is required';
  } elseif (!$doctor) {
    $errors[] = 'No assigned doctor yet';
  } else {
    $ins = db()->prepare('INSERT INTO messages (sender_id, recipient_id, body) VALUES (?, ?, ?)');
    $ins->execute([(int)$user['id'], (int)$doctor['id'], $body]);
    $info = 'Message sent';
  }
}

// Fetch conversation (last 20)
$msgs = [];
if ($doctor) {
  $conv = db()->prepare('SELECT m.*, s.name AS sender_name FROM messages m JOIN users s ON m.sender_id = s.id WHERE (sender_id = ? AND recipient_id = ?) OR (sender_id = ? AND recipient_id = ?) ORDER BY created_at DESC LIMIT 20');
  $conv->execute([(int)$user['id'], (int)$doctor['id'], (int)$doctor['id'], (int)$user['id']]);
  $msgs = $conv->fetchAll();
}

render_header('Messages', 'page-messages');
?>
  <section>
    <h2>Messages</h2>
    <?php if ($doctor): ?>
      <p class="muted">Chat with Dr. <?= htmlspecialchars($doctor['name']) ?></p>
    <?php else: ?>
      <div class="alert alert-danger">You don't have an assigned doctor yet. Book an appointment to get started.</div>
    <?php endif; ?>

    <?php if ($info): ?><div class="alert alert-success"><?= htmlspecialchars($info) ?></div><?php endif; ?>
    <?php if ($errors): ?><div class="alert alert-danger"><ul><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>

    <?php if ($doctor): ?>
      <form method="post" class="card mt-1">
        <label>Message
          <textarea name="body" rows="3" required></textarea>
        </label>
        <button class="btn" type="submit">Send</button>
      </form>

      <h3 class="mt-2">Recent</h3>
      <table class="mt-1" data-convo-peer="<?= (int)$doctor['id'] ?>">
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



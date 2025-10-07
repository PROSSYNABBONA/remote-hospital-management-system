<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/view.php';
require_once __DIR__ . '/../src/csrf.php';

$sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (verifyCsrf($_POST['csrf_token'] ?? null)) { $sent = true; }
}

render_header('Contact', 'page-contact');
?>
  <section>
    <h2>Contact Us</h2>
    <?php if ($sent): ?><div class="alert alert-success">Thanks! We will get back to you.</div><?php endif; ?>
    <form method="post">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">
      <label>Name
        <input type="text" name="name" required>
      </label>
      <label>Email
        <input type="email" name="email" required>
      </label>
      <label>Message
        <textarea name="message" rows="4" required></textarea>
      </label>
      <button class="btn" type="submit">Send</button>
    </form>
  </section>
<?php render_footer(); ?>



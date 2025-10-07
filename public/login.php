<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/view.php';
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/csrf.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
    $errors[] = 'Invalid CSRF token';
  } else {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($email === '' || $password === '') {
      $errors[] = 'Email and password are required';
    } elseif (!loginUser($email, $password)) {
      $errors[] = 'Invalid credentials';
    } else {
      header('Location: ' . (baseUrl() ?: '') . '/dashboard.php');
      exit;
    }
  }
}

render_header('Login', 'page-login');
?>
  <h2>Login</h2>
  <?php if ($errors): ?>
    <div class="alert alert-danger">
      <ul>
        <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">
    <label>Email
      <input type="email" name="email" required>
    </label>
    <label>Password
      <input type="password" name="password" required>
    </label>
    <button class="btn" type="submit">Login</button>
  </form>
<?php render_footer(); ?>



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
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $role = $_POST['role'] ?? 'patient';
    if (!in_array($role, ['patient','doctor'], true)) { $role = 'patient'; }
    if ($name === '' || $email === '' || $password === '') {
      $errors[] = 'All fields are required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $errors[] = 'Invalid email';
    } elseif ($password !== $confirm) {
      $errors[] = 'Passwords do not match';
    } else {
      $result = registerPatient($name, $email, $password, $role);
      if ($result['ok']) {
        loginUser($email, $password);
        header('Location: ' . (baseUrl() ?: '') . '/dashboard.php');
        exit;
      } else {
        $errors[] = $result['error'] ?? 'Registration failed';
      }
    }
  }
}

render_header('Register', 'page-register');
?>
  <h2>Create Account</h2>
  <?php if ($errors): ?>
    <div class="alert alert-danger">
      <ul>
        <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">
    <label>Name
      <input type="text" name="name" required>
    </label>
    <label>Email
      <input type="email" name="email" required>
    </label>
    <label>Password
      <input type="password" name="password" required>
    </label>
    <label>Confirm Password
      <input type="password" name="confirm_password" required>
    </label>
    <label>Role
      <select name="role" required>
        <option value="patient">Patient</option>
        <option value="doctor">Doctor</option>
      </select>
    </label>
    <button class="btn" type="submit">Register</button>
  </form>
<?php render_footer(); ?>



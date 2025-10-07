<?php

declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/users.php';

function loginUser(string $email, string $password): bool {
  ensureSession();
  $user = getUserByEmail($email);
  if (!$user) { return false; }
  if (!password_verify($password, $user['password_hash'])) { return false; }
  $_SESSION['user_id'] = (int)$user['id'];
  return true;
}

function logoutUser(): void {
  ensureSession();
  $_SESSION = [];
  if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'] ?? false, true);
  }
  session_destroy();
}

function registerPatient(string $name, string $email, string $password, string $role = 'patient'): array {
  $existing = getUserByEmail($email);
  if ($existing) {
    return ['ok' => false, 'error' => 'Email already registered'];
  }
  $hash = password_hash($password, PASSWORD_DEFAULT);
  // only allow patient or doctor via public registration
  $allowedRole = in_array($role, ['patient','doctor'], true) ? $role : 'patient';
  $userId = createUser($name, $email, $hash, $allowedRole);
  return ['ok' => true, 'user_id' => $userId];
}

function currentUser(): ?array {
  ensureSession();
  $userId = $_SESSION['user_id'] ?? null;
  if (!$userId) { return null; }
  return getUserById((int)$userId);
}

function requireLogin(): void {
  if (!currentUser()) {
    header('Location: /login.php');
    exit;
  }
}

function hasRole(string $role): bool {
  $user = currentUser();
  return $user && $user['role'] === $role;
}

function requireRole(string $role): void {
  if (!hasRole($role)) {
    http_response_code(403);
    echo 'Forbidden';
    exit;
  }
}



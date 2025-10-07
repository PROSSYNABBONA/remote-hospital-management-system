<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

function ensureSession(): void {
  if (session_status() === PHP_SESSION_NONE) {
    $cookieParams = session_get_cookie_params();
    $secure = strtolower(env('SESSION_SECURE', 'false')) === 'true';
    $samesite = env('SESSION_SAMESITE', 'Lax');
    $name = env('SESSION_NAME', 'patientcare_sess');
    session_name($name);
    session_set_cookie_params([
      'lifetime' => 0,
      'path' => $cookieParams['path'] ?? '/',
      'domain' => $cookieParams['domain'] ?? '',
      'secure' => $secure,
      'httponly' => true,
      'samesite' => $samesite,
    ]);
    session_start();
  }
}

function csrfToken(): string {
  ensureSession();
  if (empty($_SESSION['csrf_secret'])) {
    $_SESSION['csrf_secret'] = bin2hex(random_bytes(32));
  }
  $secret = $_SESSION['csrf_secret'];
  // Optionally tie to a form-specific key; for now, return secret
  return hash_hmac('sha256', 'form', $secret);
}

function verifyCsrf(?string $token): bool {
  ensureSession();
  if (!$token) { return false; }
  $secret = $_SESSION['csrf_secret'] ?? '';
  if ($secret === '') { return false; }
  $expected = hash_hmac('sha256', 'form', $secret);
  return hash_equals($expected, $token);
}



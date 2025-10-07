<?php

declare(strict_types=1);

// Simple .env loader without external dependencies
function loadEnv(string $envPath): array {
  $vars = [];
  if (!is_file($envPath)) {
    return $vars;
  }
  foreach (file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
    $trimmed = trim($line);
    if ($trimmed === '' || str_starts_with($trimmed, '#')) {
      continue;
    }
    $parts = explode('=', $line, 2);
    if (count($parts) === 2) {
      $key = trim($parts[0]);
      $value = trim($parts[1]);
      // Remove surrounding quotes if present
      if ((str_starts_with($value, '"') && str_ends_with($value, '"')) || (str_starts_with($value, "'") && str_ends_with($value, "'"))) {
        $value = substr($value, 1, -1);
      }
      $vars[$key] = $value;
    }
  }
  return $vars;
}

function env(string $key, ?string $default = null): ?string {
  static $ENV = null;
  if ($ENV === null) {
    $ENV = loadEnv(__DIR__ . '/../.env');
    // Fallback to process env
    foreach ($_ENV as $k => $v) { $ENV[$k] = $v; }
    foreach ($_SERVER as $k => $v) { if (is_string($v)) { $ENV[$k] = $v; } }
  }
  return $ENV[$key] ?? $default;
}

function appDebug(): bool {
  return strtolower(env('APP_DEBUG', 'false')) === 'true';
}



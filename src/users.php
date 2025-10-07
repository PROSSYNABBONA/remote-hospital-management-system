<?php

declare(strict_types=1);

require_once __DIR__ . '/db.php';

function getUserByEmail(string $email): ?array {
  $stmt = db()->prepare('SELECT id, name, email, password_hash, role, created_at FROM users WHERE email = ? LIMIT 1');
  $stmt->execute([$email]);
  $row = $stmt->fetch();
  return $row ?: null;
}

function getUserById(int $id): ?array {
  $stmt = db()->prepare('SELECT id, name, email, password_hash, role, created_at FROM users WHERE id = ? LIMIT 1');
  $stmt->execute([$id]);
  $row = $stmt->fetch();
  return $row ?: null;
}

function createUser(string $name, string $email, string $passwordHash, string $role = 'patient'): int {
  $stmt = db()->prepare('INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)');
  $stmt->execute([$name, $email, $passwordHash, $role]);
  return (int)db()->lastInsertId();
}



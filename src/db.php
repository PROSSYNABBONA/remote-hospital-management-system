<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

function db(): PDO {
  static $pdo = null;
  static $schemaUpgraded = false;
  if ($pdo instanceof PDO) {
    return $pdo;
  }

  $driver = env('DB_DRIVER', 'mysql');
  $host = env('DB_HOST', '127.0.0.1');
  $port = env('DB_PORT', '3306');
  $name = env('DB_NAME', 'patient_care');
  $user = env('DB_USER', 'root');
  $pass = env('DB_PASSWORD', '');

  if ($driver === 'mysql') {
    $dsn = "mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4";
  } elseif ($driver === 'pgsql') {
    $dsn = "pgsql:host=$host;port=$port;dbname=$name";
  } else {
    throw new RuntimeException('Unsupported DB_DRIVER');
  }

  $options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
  ];

  $pdo = new PDO($dsn, $user, $pass, $options);
  // Lightweight schema upgrade hook (idempotent)
  if (!$schemaUpgraded) {
    try {
      // Add meeting_url to appointments if missing (for teleconsult links)
      $col = $pdo->query("SHOW COLUMNS FROM appointments LIKE 'meeting_url'")->fetch();
      if (!$col) {
        $pdo->exec("ALTER TABLE appointments ADD COLUMN meeting_url VARCHAR(255) NULL AFTER status");
      }
      // Extend medical_records with structured fields if missing
      $colDiag = $pdo->query("SHOW COLUMNS FROM medical_records LIKE 'diagnosis'")->fetch();
      if (!$colDiag) {
        $pdo->exec("ALTER TABLE medical_records ADD COLUMN diagnosis VARCHAR(255) NULL AFTER note");
      }
      $colMeds = $pdo->query("SHOW COLUMNS FROM medical_records LIKE 'medications'")->fetch();
      if (!$colMeds) {
        $pdo->exec("ALTER TABLE medical_records ADD COLUMN medications TEXT NULL AFTER diagnosis");
      }
      $colVitals = $pdo->query("SHOW COLUMNS FROM medical_records LIKE 'vitals'")->fetch();
      if (!$colVitals) {
        $pdo->exec("ALTER TABLE medical_records ADD COLUMN vitals VARCHAR(255) NULL AFTER medications");
      }
    } catch (Throwable $e) {
      if (appDebug()) {
        error_log('Schema upgrade check failed: ' . $e->getMessage());
      }
    }
    $schemaUpgraded = true;
  }
  return $pdo;
}



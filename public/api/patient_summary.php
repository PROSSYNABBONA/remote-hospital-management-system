<?php

declare(strict_types=1);

require_once __DIR__ . '/../../src/auth.php';
require_once __DIR__ . '/../../src/db.php';

header('Content-Type: application/json');

requireLogin();
requireRole('doctor');

$patientId = isset($_GET['patient_id']) ? (int)$_GET['patient_id'] : 0;
if ($patientId <= 0) {
  http_response_code(400);
  echo json_encode(['ok' => false, 'error' => 'Invalid patient_id']);
  exit;
}

try {
  // Last record
  $lastRec = db()->prepare('SELECT diagnosis, vitals, medications, note, recorded_at FROM medical_records WHERE patient_id = ? ORDER BY recorded_at DESC LIMIT 1');
  $lastRec->execute([$patientId]);
  $rec = $lastRec->fetch() ?: null;

  // Counts
  $countRec = db()->prepare('SELECT COUNT(*) AS c FROM medical_records WHERE patient_id = ?');
  $countRec->execute([$patientId]);
  $recordsCount = (int)($countRec->fetch()['c'] ?? 0);

  // Next appointment (any doctor) for visibility
  $nextAppt = db()->prepare("SELECT scheduled_at, status FROM appointments WHERE patient_id = ? AND status IN ('pending','confirmed') ORDER BY scheduled_at ASC LIMIT 1");
  $nextAppt->execute([$patientId]);
  $appt = $nextAppt->fetch() ?: null;

  echo json_encode([
    'ok' => true,
    'records_count' => $recordsCount,
    'last_record' => $rec,
    'next_appointment' => $appt,
  ]);
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(['ok' => false, 'error' => 'Server error']);
}



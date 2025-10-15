<?php

declare(strict_types=1);

require_once __DIR__ . '/../../src/auth.php';
require_once __DIR__ . '/../../src/db.php';

header('Content-Type: application/json');

requireLogin();
$user = currentUser();

$mid = isset($_GET['message_id']) ? (int)$_GET['message_id'] : 0;
if ($mid <= 0) { http_response_code(400); echo json_encode(['ok'=>false,'error'=>'message_id required']); exit; }

$stmt = db()->prepare('SELECT m.*, s.name AS sender_name, r.name AS recipient_name FROM messages m JOIN users s ON m.sender_id=s.id JOIN users r ON m.recipient_id=r.id WHERE m.id = ?');
$stmt->execute([$mid]);
$m = $stmt->fetch();
if (!$m) { http_response_code(404); echo json_encode(['ok'=>false,'error'=>'not found']); exit; }

// Only allow if current user is sender or recipient
if ((int)$m['sender_id'] !== (int)$user['id'] && (int)$m['recipient_id'] !== (int)$user['id']) {
  http_response_code(403); echo json_encode(['ok'=>false]); exit; }

// Mark read if current user is recipient
if ((int)$m['recipient_id'] === (int)$user['id'] && $m['read_at'] === null) {
  $upd = db()->prepare('UPDATE messages SET read_at = CURRENT_TIMESTAMP WHERE id = ?');
  $upd->execute([$mid]);
  $m['read_at'] = date('Y-m-d H:i:s');
}

echo json_encode(['ok'=>true, 'message'=>$m]);
exit;



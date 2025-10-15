<?php

declare(strict_types=1);

require_once __DIR__ . '/../../src/auth.php';
require_once __DIR__ . '/../../src/db.php';

header('Content-Type: application/json');

requireLogin();
$user = currentUser();

$peerId = isset($_GET['peer_id']) ? (int)$_GET['peer_id'] : 0;
if ($peerId <= 0) { http_response_code(400); echo json_encode(['ok'=>false,'error'=>'peer_id required']); exit; }

$stmt = db()->prepare('SELECT m.id, m.sender_id, m.recipient_id, m.body, m.created_at, m.read_at, s.name AS sender_name FROM messages m JOIN users s ON m.sender_id=s.id WHERE (sender_id=? AND recipient_id=?) OR (sender_id=? AND recipient_id=?) ORDER BY m.created_at DESC LIMIT 50');
$stmt->execute([(int)$user['id'], $peerId, $peerId, (int)$user['id']]);
echo json_encode(['ok'=>true,'messages'=>$stmt->fetchAll()]);
exit;



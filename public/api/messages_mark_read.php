<?php

declare(strict_types=1);

require_once __DIR__ . '/../../src/auth.php';
require_once __DIR__ . '/../../src/db.php';

header('Content-Type: application/json');

requireLogin();
$user = currentUser();

$peerId = isset($_POST['peer_id']) ? (int)$_POST['peer_id'] : 0;
if ($peerId <= 0) { http_response_code(400); echo json_encode(['ok'=>false]); exit; }

$stmt = db()->prepare('UPDATE messages SET read_at = IF(read_at IS NULL, CURRENT_TIMESTAMP, read_at) WHERE recipient_id = ? AND sender_id = ?');
$stmt->execute([(int)$user['id'], $peerId]);
echo json_encode(['ok'=>true]);
exit;



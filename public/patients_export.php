<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/db.php';

requireLogin();
requireRole('doctor');

$q = trim($_GET['q'] ?? '');
$where = "WHERE role='patient'";
$params = [];
if ($q !== '') {
  $where .= " AND (name LIKE ? OR email LIKE ?)";
  $like = "%$q%";
  $params[] = $like; $params[] = $like;
}

$stmt = db()->prepare("SELECT id, name, email, created_at FROM users $where ORDER BY name");
$stmt->execute($params);
$rows = $stmt->fetchAll();

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="patients.csv"');
$out = fopen('php://output', 'w');
fputcsv($out, ['id','name','email','created_at']);
foreach ($rows as $r) {
  fputcsv($out, [$r['id'],$r['name'],$r['email'],$r['created_at']]);
}
fclose($out);
exit;



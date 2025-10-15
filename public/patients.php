<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/view.php';
require_once __DIR__ . '/../src/auth.php';

requireLogin();
requireRole('doctor');

require_once __DIR__ . '/../src/db.php';

// Filters/search/sort/pagination
$q = trim($_GET['q'] ?? '');
$sort = strtolower($_GET['sort'] ?? 'name');
$dir = strtolower($_GET['dir'] ?? 'asc');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 25;
$offset = ($page - 1) * $perPage;

$allowedSort = ['name' => 'name', 'email' => 'email', 'created_at' => 'created_at'];
$orderBy = $allowedSort[$sort] ?? 'name';
$orderDir = $dir === 'desc' ? 'DESC' : 'ASC';

$where = "WHERE role='patient'";
$params = [];
if ($q !== '') {
  $where .= " AND (name LIKE ? OR email LIKE ?)";
  $like = "%$q%";
  $params[] = $like; $params[] = $like;
}

// Total count
$cstmt = db()->prepare("SELECT COUNT(*) AS c FROM users $where");
$cstmt->execute($params);
$total = (int)($cstmt->fetch()['c'] ?? 0);

// Page data
$sql = "SELECT id, name, email, created_at FROM users $where ORDER BY $orderBy $orderDir LIMIT $perPage OFFSET $offset";
$stmt = db()->prepare($sql);
$stmt->execute($params);
$patients = $stmt->fetchAll();

$from = $total ? ($offset + 1) : 0;
$to = min($offset + $perPage, $total);

render_header('Patients', 'page-patients');
?>
  <section>
    <h2>Your Patients</h2>
    <div class="toolbar mt-1">
      <form method="get" class="field">
        <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Search name or email" />
        <button class="btn btn-secondary" type="submit">Search</button>
      </form>
      <span class="pill">Showing <?= (int)$from ?>–<?= (int)$to ?> of <?= (int)$total ?></span>
      <a class="btn" href="<?= htmlspecialchars(baseUrl()) ?>/appointments.php">New Appointment</a>
      <a class="btn btn-ghost" href="<?= htmlspecialchars(baseUrl()) ?>/patients_export.php?q=<?= urlencode($q) ?>&sort=<?= urlencode($sort) ?>&dir=<?= urlencode($dir) ?>">Export CSV</a>
    </div>

    <table class="mt-2">
      <thead>
        <tr>
          <th><a href="?q=<?= urlencode($q) ?>&sort=name&dir=<?= $sort==='name' && $dir==='asc' ? 'desc' : 'asc' ?>">Name</a></th>
          <th><a href="?q=<?= urlencode($q) ?>&sort=email&dir=<?= $sort==='email' && $dir==='asc' ? 'desc' : 'asc' ?>">Email</a></th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$patients): ?>
          <tr><td class="muted" colspan="3">No patients found.</td></tr>
        <?php else: foreach ($patients as $p): ?>
          <tr>
            <td data-patient-id="<?= (int)$p['id'] ?>"><?= htmlspecialchars($p['name']) ?></td>
            <td><?= htmlspecialchars($p['email']) ?></td>
            <td class="flex">
              <a class="btn btn-secondary" href="<?= htmlspecialchars(baseUrl()) ?>/records.php?patient_id=<?= (int)$p['id'] ?>">Add Record</a>
              <button class="btn" data-open-drawer type="button">Summary</button>
              <a class="btn" href="<?= htmlspecialchars(baseUrl()) ?>/appointments.php">Book</a>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>

    <?php if ($total > $perPage): $prev = max(1, $page-1); $next = min((int)ceil($total/$perPage), $page+1); ?>
      <div class="flex mt-2">
        <a class="btn btn-secondary" href="?q=<?= urlencode($q) ?>&sort=<?= urlencode($sort) ?>&dir=<?= urlencode($dir) ?>&page=<?= (int)$prev ?>">Prev</a>
        <span class="pill right">Page <?= (int)$page ?> of <?= (int)ceil($total/$perPage) ?></span>
        <a class="btn btn-secondary right" href="?q=<?= urlencode($q) ?>&sort=<?= urlencode($sort) ?>&dir=<?= urlencode($dir) ?>&page=<?= (int)$next ?>">Next</a>
      </div>
    <?php endif; ?>
  </section>

  <aside class="drawer" aria-label="Patient summary">
    <div class="flex">
      <h3 class="right">Patient Summary</h3>
      <button class="btn btn-ghost right" data-close-drawer type="button">Close</button>
    </div>
    <p class="muted">Recent vitals, medications, and notes will appear here.</p>
    <div class="drawer-content"></div>
  </aside>

<?php render_footer(); ?>



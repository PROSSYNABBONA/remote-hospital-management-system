<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

function baseUrl(): string {
  $configured = rtrim(env('APP_URL', ''), '/');
  if ($configured !== '') {
    return $configured;
  }
  // Fallback: derive base from current script path (works on localhost subfolders)
  $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
  $dir = rtrim(str_replace('\\', '/', dirname($scriptName)), '/.');
  return $dir === '/' ? '' : $dir;
}

function assetsBaseUrl(): string {
  $base = baseUrl();
  // If base points to /public, serve assets from its parent (project root)
  if ($base !== '' && str_ends_with($base, '/public')) {
    return substr($base, 0, -strlen('/public'));
  }
  return $base;
}

function render_header(string $title = 'Patient Care', ?string $pageClass = null): void {
  $user = currentUser();
  $csrf = csrfToken();
  $url = baseUrl();
  $assets = assetsBaseUrl();
  $bodyClass = 'has-bg' . ($pageClass ? ' ' . htmlspecialchars($pageClass) : '');
  $current = basename($_SERVER['SCRIPT_NAME'] ?? '');
  $is = fn(string $f) => $current === $f ? ' class="active"' : '';
  $unread = 0;
  if ($user) {
    try {
      $c = db()->prepare('SELECT COUNT(*) AS c FROM messages WHERE recipient_id = ? AND read_at IS NULL');
      $c->execute([(int)$user['id']]);
      $unread = (int)($c->fetch()['c'] ?? 0);
    } catch (Throwable $e) { /* ignore */ }
  }
  $userMeta = $user ? "\n<meta name=\"user-id\" content=\"" . (int)$user['id'] . "\">" : '';
  echo "<!doctype html>\n<html lang=\"en\">\n<head>\n<meta charset=\"utf-8\">\n<meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">\n<meta name=\"csrf-token\" content=\"{$csrf}\">\n<meta name=\"base-url\" content=\"{$url}\">{$userMeta}\n<link rel=\"stylesheet\" href=\"{$assets}/assets/css/style.css\">\n<title>{$title}</title>\n</head>\n<body class=\"{$bodyClass}\">\n<header class=\"site-header\">\n  <div class=\"container\">\n    <h1>Patient Centered Care</h1>\n    <button class=\"nav-toggle\" type=\"button\" aria-controls=\"primary-nav\" aria-expanded=\"false\" aria-label=\"Toggle navigation\">☰</button>\n    <nav id=\"primary-nav\">\n      ";
  if ($user) {
    if (($user['role'] ?? '') === 'doctor') {
      echo "<a href=\"{$url}/dashboard.php\"" . $is('dashboard.php') . "><span class=\"icon\" aria-hidden=\"true\">📊</span> Dashboard</a>\n";
      echo "<a href=\"{$url}/patients.php\"" . $is('patients.php') . "><span class=\"icon\" aria-hidden=\"true\">🧑‍⚕️</span> Patients</a>\n";
      echo "<a href=\"{$url}/appointments.php\"" . $is('appointments.php') . "><span class=\"icon\" aria-hidden=\"true\">📅</span> Appointments</a>\n";
      echo "<a href=\"{$url}/records.php\"" . $is('records.php') . "><span class=\"icon\" aria-hidden=\"true\">📄</span> Records</a>\n";
      echo '<a href="' . $url . '/doctor_messages.php"' . $is('doctor_messages.php') . '><span class="icon" aria-hidden="true">💬</span> Messages' . ($unread ? ' <span class="nav-badge">' . $unread . '</span>' : '') . "</a>\n";
      echo "<a href=\"{$url}/analytics.php\"" . $is('analytics.php') . "><span class=\"icon\" aria-hidden=\"true\">📈</span> Analytics</a>\n";
      echo "<a href=\"{$url}/schedule.php\"" . $is('schedule.php') . "><span class=\"icon\" aria-hidden=\"true\">🗓️</span> Schedule</a>\n";
      echo "<a href=\"{$url}/logout.php\"><span class=\"icon\" aria-hidden=\"true\">🚪</span> Logout</a>";
    } elseif (($user['role'] ?? '') === 'admin') {
      echo "<a href=\"{$url}/dashboard.php\"" . $is('dashboard.php') . "><span class=\"icon\" aria-hidden=\"true\">📊</span> Dashboard</a>\n";
      echo "<a href=\"{$url}/admin_users.php\"" . $is('admin_users.php') . "><span class=\"icon\" aria-hidden=\"true\">👥</span> Users</a>\n";
      echo "<a href=\"{$url}/admin_reports.php\"" . $is('admin_reports.php') . "><span class=\"icon\" aria-hidden=\"true\">📑</span> Reports</a>\n";
      echo "<a href=\"{$url}/admin_audit.php\"" . $is('admin_audit.php') . "><span class=\"icon\" aria-hidden=\"true\">🧾</span> Audit</a>\n";
      echo "<a href=\"{$url}/admin_settings.php\"" . $is('admin_settings.php') . "><span class=\"icon\" aria-hidden=\"true\">⚙️</span> Settings</a>\n";
      echo "<a href=\"{$url}/logout.php\"><span class=\"icon\" aria-hidden=\"true\">🚪</span> Logout</a>";
    } else { // patient
      echo "<a href=\"{$url}/dashboard.php\"" . $is('dashboard.php') . "><span class=\"icon\" aria-hidden=\"true\">📊</span> Dashboard</a>\n";
      echo "<a href=\"{$url}/appointments.php\"" . $is('appointments.php') . "><span class=\"icon\" aria-hidden=\"true\">📅</span> Appointments</a>\n";
      echo "<a href=\"{$url}/records.php\"" . $is('records.php') . "><span class=\"icon\" aria-hidden=\"true\">📄</span> Records</a>\n";
      echo "<a href=\"{$url}/prescriptions.php\"" . $is('prescriptions.php') . "><span class=\"icon\" aria-hidden=\"true\">💊</span> Prescriptions</a>\n";
      echo '<a href="' . $url . '/messages.php"' . $is('messages.php') . '><span class="icon" aria-hidden="true">💬</span> Messages' . ($unread ? ' <span class="nav-badge">' . $unread . '</span>' : '') . "</a>\n";
      echo "<a href=\"{$url}/billing.php\"" . $is('billing.php') . "><span class=\"icon\" aria-hidden=\"true\">💳</span> Billing</a>\n";
      echo "<a href=\"{$url}/teleconsults.php\"" . $is('teleconsults.php') . "><span class=\"icon\" aria-hidden=\"true\">🎥</span> Teleconsults</a>\n";
      echo "<a href=\"{$url}/logout.php\"><span class=\"icon\" aria-hidden=\"true\">🚪</span> Logout</a>";
    }
  } else {
    echo "<a href=\"{$url}/index.php\"" . $is('index.php') . "><span class=\"icon\" aria-hidden=\"true\">🏠</span> Home</a>\n";
    echo "<a href=\"{$url}/services.php\"" . $is('services.php') . "><span class=\"icon\" aria-hidden=\"true\">🧰</span> Services</a>\n";
    echo "<a href=\"{$url}/about.php\"" . $is('about.php') . "><span class=\"icon\" aria-hidden=\"true\">ℹ️</span> About</a>\n";
    echo "<a href=\"{$url}/faq.php\"" . $is('faq.php') . "><span class=\"icon\" aria-hidden=\"true\">❓</span> FAQ</a>\n";
    echo "<a href=\"{$url}/contact.php\"" . $is('contact.php') . "><span class=\"icon\" aria-hidden=\"true\">✉️</span> Contact</a>\n";
    echo "<a href=\"{$url}/login.php\"" . $is('login.php') . "><span class=\"icon\" aria-hidden=\"true\">🔑</span> Login</a>\n";
    echo "<a href=\"{$url}/register.php\"" . $is('register.php') . "><span class=\"icon\" aria-hidden=\"true\">✍️</span> Register</a>";
  }
  echo "\n    </nav>\n  </div>\n</header>\n<main class=\"container\">\n";
}

function render_footer(): void {
  $url = baseUrl();
  $assets = assetsBaseUrl();
  echo "</main>\n<script src=\"{$assets}/assets/js/app.js\"></script>\n</body>\n</html>";
}



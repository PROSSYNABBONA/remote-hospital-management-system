<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/auth.php';

logoutUser();
require_once __DIR__ . '/../src/view.php';
header('Location: ' . (baseUrl() ?: '') . '/login.php');
exit;



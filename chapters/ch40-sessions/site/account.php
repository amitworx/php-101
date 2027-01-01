<?php

declare(strict_types=1);

require __DIR__ . '/../src/session.php';

const IDLE_SECONDS = 30 * 60;
const MAX_SECONDS = 8 * 60 * 60;

openSession();

$now = time() + (int) ($_SERVER['HTTP_X_TEST_MINUTES'] ?? 0) * 60; // only for the demo
$user = $_SESSION['user'] ?? null;
$expired = $user !== null
    && ($now - $_SESSION['last_seen'] > IDLE_SECONDS || $now - $_SESSION['since'] > MAX_SECONDS);

if ($user === null || $expired) {
    $_SESSION = [];
    http_response_code(401);
    exit("Please log in.\n");
}

$_SESSION['last_seen'] = $now;
echo "Welcome back, $user!\n";

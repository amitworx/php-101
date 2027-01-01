<?php

declare(strict_types=1);

$theme = $_COOKIE['theme'] ?? 'light';

if (in_array($_GET['set'] ?? null, ['light', 'dark'], true)) {
    $theme = $_GET['set'];
    setcookie('theme', $theme, [
        'expires' => time() + 365 * 24 * 60 * 60,
        'path' => '/',
        'secure' => true,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

echo "The page is $theme.\n";

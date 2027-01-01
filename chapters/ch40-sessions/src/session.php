<?php

declare(strict_types=1);

function openSession(): void
{
    session_name('shop');
    session_start([
        'use_strict_mode' => true,
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'cookie_secure' => ($_SERVER['HTTPS'] ?? '') === 'on',
    ]);
}

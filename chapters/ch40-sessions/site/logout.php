<?php

declare(strict_types=1);

require __DIR__ . '/../src/session.php';

openSession();

$_SESSION = [];
setcookie(session_name(), '', ['expires' => 1, 'path' => '/']);
session_destroy();

echo "Goodbye!\n";

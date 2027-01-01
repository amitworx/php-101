<?php

declare(strict_types=1);

require __DIR__ . '/../src/session.php';

openSession();
$_SESSION['visits'] = ($_SESSION['visits'] ?? 0) + 1;

echo "This is visit number {$_SESSION['visits']}.\n";

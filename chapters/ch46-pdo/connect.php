<?php

declare(strict_types=1);

$pdo = new PDO('sqlite::memory:', options: [
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

echo $pdo->getAttribute(PDO::ATTR_DRIVER_NAME), "\n";
echo $pdo->query('SELECT 6 * 7')->fetchColumn(), "\n";
echo implode(', ', array_intersect(['mysql', 'pgsql', 'sqlite'], PDO::getAvailableDrivers())), "\n";

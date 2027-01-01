<?php

// Output varies from run to run.
declare(strict_types=1);

$pdo = new PDO('sqlite::memory:', options: [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
$pdo->exec('CREATE TABLE orders (id INTEGER PRIMARY KEY, customer TEXT, total INTEGER)');
$pdo->exec("WITH RECURSIVE n(i) AS (SELECT 1 UNION ALL SELECT i + 1 FROM n WHERE i < 200000) INSERT INTO orders SELECT i, 'Customer ' || i, i FROM n");

function allAtOnce(PDO $pdo): array
{
    return $pdo->query('SELECT * FROM orders')->fetchAll();
}

/** @return Generator<int, array<string, mixed>> */
function oneByOne(PDO $pdo): Generator
{
    yield from $pdo->query('SELECT * FROM orders');
}

foreach (['oneByOne', 'allAtOnce'] as $way) {
    memory_reset_peak_usage();
    $before = memory_get_usage();
    $file = fopen('php://temp/maxmemory:0', 'w');
    foreach ($way($pdo) as $order) {
        fputcsv($file, $order, ';', '"', '');
    }
    printf("%-10s %6.1f MB at the peak, %.1f MB written\n", $way, (memory_get_peak_usage() - $before) / 1024 / 1024, ftell($file) / 1024 / 1024);
}

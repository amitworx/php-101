<?php

// Needs PostgreSQL
// Output varies a little with the version of PostgreSQL.
declare(strict_types=1);

require __DIR__ . '/../../tools/postgres.php';
require __DIR__ . '/src/big_shop.php';

$pdo = postgres();
bigShop($pdo);

function plan(PDO $pdo, string $sql): void
{
    $lines = $pdo->query("EXPLAIN (ANALYZE, COSTS OFF, TIMING OFF, SUMMARY OFF, BUFFERS OFF) $sql")->fetchAll(PDO::FETCH_COLUMN);
    echo implode("\n", $lines), "\n\n";
}

$sql = 'SELECT id, total FROM orders WHERE customer_id = 77 ORDER BY placed_at DESC LIMIT 5';
plan($pdo, $sql);

$pdo->exec('CREATE INDEX orders_by_customer ON orders (customer_id, placed_at)');
plan($pdo, $sql);

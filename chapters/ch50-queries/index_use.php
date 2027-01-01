<?php

// Needs PostgreSQL
// Output varies a little with the version of PostgreSQL.
declare(strict_types=1);

require __DIR__ . '/../../tools/postgres.php';
require __DIR__ . '/src/big_shop.php';

$pdo = postgres();
bigShop($pdo);
$pdo->exec('CREATE INDEX by_date ON orders (placed_at)');
$pdo->exec("CREATE INDEX only_open ON orders (placed_at) WHERE status = 'open'");

$questions = [
    'A function around the column' => "date(placed_at) = '2026-03-01'",
    'The same as a range' => "placed_at >= '2026-03-01' AND placed_at < '2026-03-02'",
    'Nearly all rows' => "placed_at > '2026-01-02'",
    'Only the open ones' => "status = 'open' AND placed_at < '2026-03-01'",
];
foreach ($questions as $name => $where) {
    $plan = implode(' ', $pdo->query("EXPLAIN (COSTS OFF) SELECT * FROM orders WHERE $where")->fetchAll(PDO::FETCH_COLUMN));
    preg_match('/Seq Scan|only_open|by_date/', $plan, $way);
    echo str_pad($name, 30), $way[0], "\n";
}

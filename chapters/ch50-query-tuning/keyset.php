<?php

// Needs PostgreSQL
// Output varies a little with the version of PostgreSQL.
declare(strict_types=1);

require __DIR__ . '/../../tools/postgres.php';
require __DIR__ . '/src/big_shop.php';

$pdo = postgres();
bigShop($pdo);
$pdo->exec('CREATE INDEX newest_first ON orders (placed_at DESC, id DESC)');

/** @return array{rows: list<array<string, mixed>>, next: ?string} */
function page(PDO $pdo, int $size, ?string $cursor = null): array
{
    $where = '';
    $values = [];
    if ($cursor !== null) {
        $values = json_decode((string) base64_decode($cursor, true), true, flags: JSON_THROW_ON_ERROR);
        $where = 'WHERE (placed_at, id) < (?, ?)';
    }
    $query = $pdo->prepare("SELECT id, placed_at FROM orders $where ORDER BY placed_at DESC, id DESC LIMIT " . ($size + 1));
    $query->execute($values);
    $rows = $query->fetchAll();
    $hasMore = count($rows) > $size;
    $rows = array_slice($rows, 0, $size);
    $last = $rows === [] ? null : $rows[count($rows) - 1];

    return ['rows' => $rows, 'next' => $hasMore ? base64_encode(json_encode([$last['placed_at'], $last['id']])) : null];
}

$first = page($pdo, 3);
$second = page($pdo, 3, $first['next']);
echo implode(', ', array_column($first['rows'], 'id')), ' | ', implode(', ', array_column($second['rows'], 'id')), "\n\n";

$read = function (string $sql) use ($pdo): int {
    $plan = $pdo->query("EXPLAIN (ANALYZE, FORMAT JSON) $sql")->fetchColumn();
    $node = json_decode($plan, true)[0]['Plan'];
    while (isset($node['Plans'])) {
        $node = $node['Plans'][0];
    }

    return (int) $node['Actual Rows'];
};
echo 'OFFSET reads ', $read('SELECT id FROM orders ORDER BY placed_at DESC, id DESC LIMIT 20 OFFSET 40000'), " rows\n";
echo 'Keyset reads ', $read("SELECT id FROM orders WHERE (placed_at, id) < ('2026-03-11 06:40', 10000)
    ORDER BY placed_at DESC, id DESC LIMIT 20"), " rows\n";

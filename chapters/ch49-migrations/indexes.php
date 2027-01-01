<?php

declare(strict_types=1);

require __DIR__ . '/../../tools/Sql.php';

$db = new Sql();
$db->run('CREATE TABLE orders (id INTEGER PRIMARY KEY, customer_id INTEGER, status TEXT, placed_at TEXT)');

$plan = function (string $sql) use ($db): void {
    $steps = $db->pdo->query("EXPLAIN QUERY PLAN $sql")->fetchAll(PDO::FETCH_ASSOC);
    echo implode(' + ', array_column($steps, 'detail')), "\n";
};
$question = 'SELECT * FROM orders WHERE customer_id = 7 ORDER BY placed_at';

$plan($question);
$db->run('CREATE INDEX orders_by_customer ON orders (customer_id, placed_at)');
$plan($question);
$plan("SELECT * FROM orders WHERE placed_at > '2027-01-01'");

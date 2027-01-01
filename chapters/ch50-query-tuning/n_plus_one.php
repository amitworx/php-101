<?php

declare(strict_types=1);

require __DIR__ . '/src/CountingPdo.php';

$pdo = new CountingPdo('sqlite::memory:');
$pdo->exec('CREATE TABLE customers (id INTEGER PRIMARY KEY, name TEXT);
    CREATE TABLE orders (id INTEGER PRIMARY KEY, customer_id INTEGER, total INTEGER)');
for ($i = 1; $i <= 20; $i++) {
    $pdo->exec("INSERT INTO customers (name) VALUES ('Customer $i')");
    $pdo->exec("INSERT INTO orders (customer_id, total) VALUES ($i, 100), ($i, $i)");
}

function slow(PDO $pdo): array
{
    $query = $pdo->prepare('SELECT id, name FROM customers ORDER BY id');
    $query->execute();
    $result = [];
    foreach ($query->fetchAll() as $customer) {
        $orders = $pdo->prepare('SELECT total FROM orders WHERE customer_id = ?');
        $orders->execute([$customer['id']]);
        $result[$customer['name']] = array_sum($orders->fetchAll(PDO::FETCH_COLUMN));
    }

    return $result;
}

function withJoin(PDO $pdo): array
{
    $query = $pdo->prepare('SELECT c.name, COALESCE(SUM(o.total), 0)
        FROM customers c LEFT JOIN orders o ON o.customer_id = c.id GROUP BY c.id ORDER BY c.id');
    $query->execute();

    return $query->fetchAll(PDO::FETCH_KEY_PAIR);
}

function withTwoQueries(PDO $pdo): array
{
    $query = $pdo->prepare('SELECT id, name FROM customers ORDER BY id');
    $query->execute();
    $customers = $query->fetchAll(PDO::FETCH_KEY_PAIR);

    $marks = implode(', ', array_fill(0, count($customers), '?'));
    $query = $pdo->prepare("SELECT customer_id, total FROM orders WHERE customer_id IN ($marks)");
    $query->execute(array_keys($customers));
    $sums = [];
    foreach ($query->fetchAll() as $order) {
        $sums[$order['customer_id']] = ($sums[$order['customer_id']] ?? 0) + $order['total'];
    }

    return array_combine($customers, array_map(fn (int $id): int => $sums[$id] ?? 0, array_keys($customers)));
}

foreach ([slow(...), withJoin(...), withTwoQueries(...)] as $way) {
    $pdo->count = 0;
    $result = $way($pdo);
    printf("%-15s %2d queries, customer 7 has %d\n", new ReflectionFunction($way)->getName(), $pdo->count, $result['Customer 7']);
}

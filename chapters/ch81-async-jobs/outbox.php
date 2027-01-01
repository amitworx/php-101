<?php

// Needs PostgreSQL
declare(strict_types=1);

require __DIR__ . '/../../tools/postgres.php';

$pdo = postgres();
$pdo->exec('CREATE TABLE orders (id int PRIMARY KEY, total int NOT NULL CHECK (total > 0));
    CREATE TABLE outbox (id bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY, type text NOT NULL, data jsonb NOT NULL)');

function placeOrder(PDO $pdo, int $id, int $total): void
{
    $pdo->beginTransaction();
    try {
        $pdo->prepare('INSERT INTO outbox (type, data) VALUES (?, ?)')->execute(['OrderPlaced', json_encode(['order' => $id])]);
        $pdo->prepare('INSERT INTO orders VALUES (?, ?)')->execute([$id, $total]);
        $pdo->commit();
        echo "Order $id saved\n";
    } catch (PDOException) {
        $pdo->rollBack();
        echo "Order $id refused\n";
    }
}

/** @param callable(string, string): void $publish */
function relay(PDO $pdo, callable $publish): void
{
    $pdo->beginTransaction();
    $rows = $pdo->query('SELECT id, type, data FROM outbox ORDER BY id LIMIT 100 FOR UPDATE SKIP LOCKED')->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $row) {
        $publish($row['type'], $row['data']);
        $pdo->prepare('DELETE FROM outbox WHERE id = ?')->execute([$row['id']]);
    }
    $pdo->commit();
}

placeOrder($pdo, 1, 500);
placeOrder($pdo, 2, 0);
placeOrder($pdo, 3, 900);
relay($pdo, fn (string $type, string $data) => print("  to the queue: $type $data\n"));
echo 'Left in the outbox: ', $pdo->query('SELECT COUNT(*) FROM outbox')->fetchColumn(), "\n";

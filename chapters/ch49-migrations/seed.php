<?php

declare(strict_types=1);

require __DIR__ . '/src/Migrator.php';

function seedDemo(PDO $pdo, int $customers, int $seed): void
{
    $random = new Random\Randomizer(new Random\Engine\Mt19937($seed));
    $first = ['Asha', 'Ben', 'Cleo', 'Dev', 'Eva'];
    $last = ['Nair', 'Cole', 'Roy', 'Rao', 'Cohen'];
    $addCustomer = $pdo->prepare('INSERT INTO customers (name, email) VALUES (?, ?)');
    $addOrder = $pdo->prepare('INSERT INTO orders (customer_id, total, placed_at) VALUES (?, ?, ?)');

    for ($i = 1; $i <= $customers; $i++) {
        $name = $first[$random->getInt(0, 4)] . ' ' . $last[$random->getInt(0, 4)];
        $addCustomer->execute([$name, "customer$i@example.com"]);
        $id = (int) $pdo->lastInsertId();
        for ($n = $random->getInt(0, 3); $n > 0; $n--) {
            $addOrder->execute([$id, $random->getInt(1, 90) * 50, sprintf('2026-12-%02d', $random->getInt(1, 31))]);
        }
    }
}

$pdo = new PDO('sqlite::memory:');
new Migrator($pdo, __DIR__ . '/migrations')->up();
seedDemo($pdo, customers: 50, seed: 7);

echo $pdo->query('SELECT COUNT(*) FROM customers')->fetchColumn(), " customers\n";
echo $pdo->query("SELECT COUNT(*) FROM customers WHERE email LIKE '%@example.com'")->fetchColumn(), " with a harmless address\n";

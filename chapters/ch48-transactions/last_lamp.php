<?php

// Needs PostgreSQL
declare(strict_types=1);

require __DIR__ . '/../../tools/postgres.php';

$pdo = postgres();
$pdo->exec("CREATE TABLE stock (product text PRIMARY KEY, pieces integer NOT NULL CHECK (pieces >= 0))");
$pdo->exec("INSERT INTO stock VALUES ('lamp', 1)");

function sell(PDO $pdo, string $product): bool
{
    $query = $pdo->prepare('UPDATE stock SET pieces = pieces - 1 WHERE product = ? AND pieces > 0');
    $query->execute([$product]);

    return $query->rowCount() === 1;
}

var_dump(sell($pdo, 'lamp'), sell($pdo, 'lamp'));

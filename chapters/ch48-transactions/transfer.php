<?php

// Needs PostgreSQL
declare(strict_types=1);

require __DIR__ . '/../../tools/postgres.php';

function transfer(PDO $pdo, int $from, int $to, int $amount): void
{
    $pdo->beginTransaction();
    try {
        $change = $pdo->prepare('UPDATE accounts SET balance = balance + ? WHERE id = ?');
        $change->execute([-$amount, $from]);
        $change->execute([$amount, $to]);
        if ($change->rowCount() !== 1) {
            throw new DomainException("There's no account $to.");
        }
        $pdo->commit();
    } catch (Throwable $problem) {
        $pdo->rollBack();
        throw $problem;
    }
}

function balances(PDO $pdo): string
{
    return json_encode($pdo->query('SELECT name, balance FROM accounts ORDER BY id')->fetchAll(PDO::FETCH_KEY_PAIR));
}

$pdo = postgres();
$pdo->exec("CREATE TABLE accounts (
    id      integer PRIMARY KEY,
    name    text NOT NULL,
    balance integer NOT NULL CHECK (balance >= 0)
)");
$pdo->exec("INSERT INTO accounts VALUES (1, 'Asha', 1000), (2, 'Ben', 200)");

transfer($pdo, from: 1, to: 2, amount: 300);
echo balances($pdo), "\n";

foreach ([[1, 99, 300], [2, 1, 9000]] as [$from, $to, $amount]) {
    try {
        transfer($pdo, $from, $to, $amount);
    } catch (DomainException $problem) {
        echo $problem->getMessage(), "\n";
    } catch (PDOException $problem) {
        echo 'The database said no: ', $problem->getCode(), "\n";
    }
    echo balances($pdo), "\n";
}

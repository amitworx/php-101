<?php

// Needs PostgreSQL
declare(strict_types=1);

require __DIR__ . '/../../tools/postgres.php';

$pdo = postgres();
$pdo->exec('CREATE TABLE accounts (id integer PRIMARY KEY, balance integer NOT NULL)');
$pdo->exec('INSERT INTO accounts VALUES (1, 1000), (2, 1000)');

$transfer = function (PDO $pdo, int $from, int $to): void {
    $pdo->beginTransaction();
    try {
        $change = $pdo->prepare('UPDATE accounts SET balance = balance + ? WHERE id = ?');
        $change->execute([-100, $from]);
        usleep(500_000); // time to get in each other's way
        $change->execute([100, $to]);
        $pdo->commit();
    } catch (PDOException $problem) {
        $pdo->rollBack();
        throw $problem;
    }
};

$other = proc_open([PHP_BINARY, __DIR__ . '/deadlock_other.php'], [1 => ['pipe', 'w']], $pipes);
fgets($pipes[1]); // wait until it's ready

for ($try = 1; $try <= 3; $try++) {
    try {
        $transfer($pdo, 1, 2);
        echo "Done at try number $try\n";
        break;
    } catch (PDOException $problem) {
        echo "Try $try failed: {$problem->getCode()} (deadlock detected)\n";
    }
}
echo stream_get_contents($pipes[1]);
proc_close($other);
echo json_encode($pdo->query('SELECT id, balance FROM accounts ORDER BY id')->fetchAll(PDO::FETCH_KEY_PAIR)), "\n";

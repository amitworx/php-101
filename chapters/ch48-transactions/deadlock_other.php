<?php

declare(strict_types=1);

require __DIR__ . '/../../tools/postgres.php';

// This one transfers from 2 to 1, and so it locks the rows in the opposite order.
$pdo = postgres();
$change = $pdo->prepare('UPDATE accounts SET balance = balance + ? WHERE id = ?');

$pdo->beginTransaction();
$change->execute([-100, 2]);
echo "ready\n";
$pdo->exec("SET LOCAL deadlock_timeout = '20s'"); // so the first script is the one that gives way
sleep(1);
$change->execute([100, 1]);
$pdo->commit();
echo "The other transfer is done, too\n";

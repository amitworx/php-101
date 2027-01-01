<?php

// Needs PostgreSQL
declare(strict_types=1);

require __DIR__ . '/../../tools/postgres.php';

$asha = postgres();
$ben = postgres();
$asha->exec("CREATE TABLE seats (id integer PRIMARY KEY, guest text)");
$asha->exec("INSERT INTO seats VALUES (1, NULL), (2, NULL), (3, NULL)");

$asha->beginTransaction();
$asha->query('SELECT * FROM seats WHERE id = 1 FOR UPDATE');
echo "Asha is thinking about seat 1.\n";

$ben->beginTransaction();
$ben->exec("SET LOCAL lock_timeout = '200ms'");
try {
    $ben->query('SELECT * FROM seats WHERE id = 1 FOR UPDATE');
} catch (PDOException $problem) {
    echo 'Ben waited, and gave up: ', $problem->getCode(), "\n";
}
$ben->rollBack();

$ben->beginTransaction();
$free = $ben->query('SELECT id FROM seats WHERE guest IS NULL ORDER BY id LIMIT 1 FOR UPDATE SKIP LOCKED')->fetchColumn();
echo "Ben takes the next free seat: $free\n";
$ben->commit();
$asha->commit();

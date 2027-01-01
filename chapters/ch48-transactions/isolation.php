<?php

// Needs PostgreSQL
declare(strict_types=1);

require __DIR__ . '/../../tools/postgres.php';

$asha = postgres();
$ben = postgres();
$asha->exec("CREATE TABLE stock (product text PRIMARY KEY, pieces integer NOT NULL)");
$asha->exec("INSERT INTO stock VALUES ('lamp', 5)");

$see = fn (PDO $who): int => $who->query("SELECT pieces FROM stock WHERE product = 'lamp'")->fetchColumn();

$asha->beginTransaction();
$asha->exec("UPDATE stock SET pieces = 1 WHERE product = 'lamp'");
echo "Asha isn't finished. She sees {$see($asha)}, and Ben sees {$see($ben)}.\n";
$asha->commit();
echo "Asha has committed. Ben sees {$see($ben)}.\n\n";

foreach (['READ COMMITTED', 'REPEATABLE READ'] as $level) {
    $ben->beginTransaction();
    $ben->exec("SET TRANSACTION ISOLATION LEVEL $level");
    $first = $see($ben);
    $asha->exec("UPDATE stock SET pieces = pieces + 10 WHERE product = 'lamp'");
    echo "$level: first $first, then {$see($ben)}\n";
    $ben->commit();
}

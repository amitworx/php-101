<?php

// Needs PostgreSQL
// Output varies from run to run.
declare(strict_types=1);

require __DIR__ . '/../../tools/postgres.php';

$pdo = postgres();
$pdo->exec('CREATE TABLE measurements (sensor int NOT NULL, value int NOT NULL)');
$rows = array_map(fn (int $i): array => [$i % 10, $i], range(1, 2000));

function measure(string $name, PDO $pdo, Closure $work): void
{
    $pdo->exec('TRUNCATE measurements');
    $start = hrtime(true);
    $work();
    printf("%-34s %5d ms\n", $name, (hrtime(true) - $start) / 1e6);
}

$insert = $pdo->prepare('INSERT INTO measurements VALUES (?, ?)');
measure('one by one', $pdo, fn () => array_walk($rows, fn (array $row) => $insert->execute($row)));
measure('one by one, in one transaction', $pdo, function () use ($pdo, $rows, $insert): void {
    $pdo->beginTransaction();
    array_walk($rows, fn (array $row) => $insert->execute($row));
    $pdo->commit();
});
measure('500 rows per INSERT', $pdo, function () use ($pdo, $rows): void {
    foreach (array_chunk($rows, 500) as $chunk) {
        $marks = implode(', ', array_fill(0, count($chunk), '(?, ?)'));
        $pdo->prepare("INSERT INTO measurements VALUES $marks")->execute(array_merge(...$chunk));
    }
});

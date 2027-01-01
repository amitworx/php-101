<?php

// Output varies from run to run.
declare(strict_types=1);

$pdo = new PDO('sqlite::memory:');
$pdo->exec('CREATE TABLE points (id INTEGER PRIMARY KEY, x INTEGER)');

$measure = function (string $name, callable $work): void {
    $start = hrtime(true);
    $work();
    printf("%-22s %6.1f ms\n", $name, (hrtime(true) - $start) / 1e6);
};
$rows = range(1, 20_000);

$measure('One at a time', function () use ($pdo, $rows): void {
    $insert = $pdo->prepare('INSERT INTO points (x) VALUES (?)');
    foreach ($rows as $x) {
        $insert->execute([$x]);
    }
});
$measure('500 at a time', function () use ($pdo, $rows): void {
    $pdo->beginTransaction();
    $insert = $pdo->prepare('INSERT INTO points (x) VALUES ' . implode(', ', array_fill(0, 500, '(?)')));
    foreach (array_chunk($rows, 500) as $chunk) {
        $insert->execute($chunk);
    }
    $pdo->commit();
});

<?php

// Needs PostgreSQL
declare(strict_types=1);

require __DIR__ . '/../../tools/postgres.php';
require __DIR__ . '/src/Queue.php';
require __DIR__ . '/src/Worker.php';

$pdo = postgres();
$queue = new Queue($pdo);
$queue->createTable();
$at = fn (string $time): DateTimeImmutable => new DateTimeImmutable("2027-01-15 $time+00:00");

$mailServerIsBack = $at('12:01:00');
$clock = $at('12:00:00');
$worker = new Worker($queue, [
    'receipt' => function (array $data) use (&$clock, $mailServerIsBack): void {
        $clock >= $mailServerIsBack || throw new RuntimeException('Mail server is down');
    },
    'picture' => fn (array $data) => throw new RuntimeException("{$data['file']} is broken"),
]);

$queue->push('receipt', ['order' => 7], $clock);
$queue->push('picture', ['file' => 'cat.jpg'], $clock);
foreach (['12:00:00', '12:00:10', '12:01:10', '12:07:10'] as $time) {
    $clock = $at($time);
    $worker->runDue($clock);
}
echo 'Dead: ', $pdo->query("SELECT type || ' (' || last_error || ')' FROM jobs WHERE status = 'dead'")->fetchColumn(), "\n";

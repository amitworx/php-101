<?php

// Needs PostgreSQL
declare(strict_types=1);

require __DIR__ . '/../../../tools/postgres.php';
require __DIR__ . '/../src/Queue.php';

// 1. a) No, the visitor is waiting  b) Yes  c) Yes, in portions  d) No. It belongs in the order's transaction.

// 2. One UPDATE is enough.
$pdo = postgres();
$queue = new Queue($pdo);
$queue->createTable();
function retryDead(PDO $pdo, DateTimeImmutable $now): int
{
    $query = $pdo->prepare("UPDATE jobs SET status = 'waiting', attempts = 0, run_at = ? WHERE status = 'dead'");
    $query->execute([$now->format(DATE_ATOM)]);

    return $query->rowCount();
}
$now = new DateTimeImmutable('2027-01-15 12:00:00+00:00');
$queue->push('picture', ['file' => 'cat.jpg'], $now);
$pdo->exec("UPDATE jobs SET status = 'dead', attempts = 4");
assert($queue->take($now) === null);
assert(retryDead($pdo, $now) === 1 && $queue->take($now)?->attempts === 1);

// 3. The chance comes in from outside, so the test is steady.
function pauseWithJitter(int $attempts, callable $random): int
{
    $pause = min(Queue::pause($attempts), 3600);

    return $random(intdiv($pause, 2), $pause);
}
assert(pauseWithJitter(1, max(...)) === 10 && pauseWithJitter(1, min(...)) === 5);
assert(pauseWithJitter(9, max(...)) === 3600);

// 4. A column started_at. Every minute: UPDATE jobs SET status = 'waiting' WHERE status = 'running' AND started_at <
//    now() - interval '10 minutes'. The limit must be longer than the longest job. Otherwise, it runs twice at once.

echo "All checks passed.\n";

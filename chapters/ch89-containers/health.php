<?php

declare(strict_types=1);

/**
 * @param array<string, callable(): bool> $checks
 * @return array{status: int, body: string}
 */
function readiness(array $checks): array
{
    $results = [];
    foreach ($checks as $name => $check) {
        try {
            $results[$name] = $check() ? 'ok' : 'failed';
        } catch (Throwable) {
            $results[$name] = 'failed'; // the details belong in the log, not in the answer
        }
    }

    return ['status' => in_array('failed', $results, true) ? 503 : 200, 'body' => json_encode($results, JSON_THROW_ON_ERROR)];
}

$database = new PDO('sqlite::memory:');
$answer = readiness([
    'database' => fn (): bool => $database->query('SELECT 1')->fetchColumn() === 1,
    'disk' => fn (): bool => disk_free_space(__DIR__) > 10 * 1024 * 1024,
]);
echo $answer['status'], ' ', $answer['body'], "\n";

$answer = readiness(['database' => fn () => throw new PDOException('connection refused, password shop:secret')]);
echo $answer['status'], ' ', $answer['body'], "\n";

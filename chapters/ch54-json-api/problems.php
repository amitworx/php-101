<?php

declare(strict_types=1);

require __DIR__ . '/src/Problem.php';

$tries = [
    fn () => NewOrder::fromJson('{"email": '),
    fn () => NewOrder::fromJson('{"email": "asha@example.com", "lines": []}'),
    fn () => throw new PDOException('SQLSTATE[42S02]: no such table: orders'),
];
foreach ($tries as $try) {
    try {
        $try();
    } catch (Throwable $error) {
        $problem = Problem::from($error, requestId: 'req-8f3a');
        echo $problem->status, ' ', json_encode($problem, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), "\n";
    }
}

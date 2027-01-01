<?php

// Output varies from run to run.
declare(strict_types=1);

function stopwatch(string $name, Closure $work): void
{
    $start = hrtime(true);
    $work();
    printf("%-26s %7.1f ms\n", $name, (hrtime(true) - $start) / 1e6);
}

$blocked = range(1, 20_000, 4);
$visitors = range(1, 20_000);
stopwatch('in_array in a loop', function () use ($blocked, $visitors): void {
    array_filter($visitors, fn (int $id): bool => !in_array($id, $blocked, true));
});
stopwatch('isset with keys', function () use ($blocked, $visitors): void {
    $keys = array_flip($blocked);
    array_filter($visitors, fn (int $id): bool => !isset($keys[$id]));
});
$parts = array_fill(0, 2000, range(1, 10));
stopwatch('array_merge in a loop', function () use ($parts): void {
    $all = [];
    foreach ($parts as $part) {
        $all = array_merge($all, $part);
    }
});
stopwatch('array_merge once', fn (): array => array_merge(...$parts));

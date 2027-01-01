<?php

// Output varies from run to run.
declare(strict_types=1);

/** @return array{float, mixed} milliseconds and result */
function measure(callable $work): array
{
    $start = hrtime(true);
    $result = $work();

    return [(hrtime(true) - $start) / 1_000_000, $result];
}

$names = array_map(fn (int $i): string => "user$i", range(1, 5_000));

[$slow, $a] = measure(fn (): int => count(array_filter($names, fn (string $n): bool => in_array($n, $names, true))));

$index = array_flip($names);
[$fast, $b] = measure(fn (): int => count(array_filter($names, fn (string $n): bool => isset($index[$n]))));

printf("in_array: %7.1f ms\nisset:    %7.1f ms\nSame result: %s\n", $slow, $fast, $a === $b ? 'yes' : 'no');

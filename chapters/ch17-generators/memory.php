<?php

// Output varies.
declare(strict_types=1);

function numbers(int $count): Generator
{
    for ($i = 1; $i <= $count; $i++) {
        yield $i;
    }
}

function megabytes(callable $work): string
{
    memory_reset_peak_usage();
    $before = memory_get_usage();
    $work();

    return number_format((memory_get_peak_usage() - $before) / 1_048_576, 2) . ' MB';
}

echo 'Array:     ', megabytes(fn () => array_sum(range(1, 1_000_000))), "\n";
echo 'Generator: ', megabytes(function (): void {
    $sum = 0;
    foreach (numbers(1_000_000) as $number) {
        $sum += $number;
    }
}), "\n";

<?php

// Output varies from run to run.
declare(strict_types=1);

final readonly class Point
{
    public function __construct(public int $x, public int $y) {}
}

function weigh(string $what, Closure $make): void
{
    $before = memory_get_usage();
    $things = $make();
    $bytes = memory_get_usage() - $before;
    printf("%-34s %6.1f MB for %d\n", $what, $bytes / 1024 / 1024, count($things));
}

weigh('numbers in a list', fn (): array => range(1, 100_000));
weigh('small arrays with two keys', fn (): array => array_map(fn (int $i): array => ['x' => $i, 'y' => $i], range(1, 100_000)));
weigh('objects with two properties', fn (): array => array_map(fn (int $i): Point => new Point($i, $i), range(1, 100_000)));
weigh('numbers in a SplFixedArray', fn (): SplFixedArray => SplFixedArray::fromArray(range(1, 100_000)));

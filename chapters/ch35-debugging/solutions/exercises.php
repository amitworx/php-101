<?php

declare(strict_types=1);

// 1. There's no average of nothing. null says so, and the caller has to think about it.
/** @param list<int|float> $numbers */
function average(array $numbers): ?float
{
    return $numbers === [] ? null : array_sum($numbers) / count($numbers);
}
assert(average([]) === null);
assert(average([1, 2, 6]) === 3.0);

// 2. Look in the middle and throw away half. That's how "git bisect" works.
/** @param list<mixed> $items */
function bisect(array $items, callable $isBad): int
{
    $low = 0;
    $high = count($items) - 1;
    while ($low < $high) {
        $middle = intdiv($low + $high, 2);
        if ($isBad($items[$middle])) {
            $high = $middle;
        } else {
            $low = $middle + 1;
        }
    }

    return $low;
}
$checks = 0;
$found = bisect(range(0, 999), function (int $n) use (&$checks): bool {
    $checks++;

    return $n >= 731;
});
assert($found === 731 && $checks <= 10);

// 3. One total for each name, in milliseconds.
final class Stopwatch
{
    /** @var array<string, int> */
    private array $running = [];

    /** @var array<string, float> */
    public private(set) array $totals = [];

    public function start(string $name): void
    {
        $this->running[$name] = hrtime(true);
    }

    public function stop(string $name): void
    {
        $nanoseconds = hrtime(true) - $this->running[$name];
        $this->totals[$name] = ($this->totals[$name] ?? 0.0) + $nanoseconds / 1_000_000;
        unset($this->running[$name]);
    }
}
$watch = new Stopwatch();
foreach ([1, 2] as $_) {
    $watch->start('nap');
    usleep(2_000);
    $watch->stop('nap');
}
assert($watch->totals['nap'] >= 2.0);

echo "All checks passed.\n";

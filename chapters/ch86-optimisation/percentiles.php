<?php

declare(strict_types=1);

/** @param non-empty-list<int> $times */
function percentile(array $times, int $percent): int
{
    sort($times);

    return $times[(int) ceil(count($times) * $percent / 100) - 1];
}

$times = [...array_fill(0, 90, 100), ...array_fill(0, 8, 400), 9000, 20000]; // milliseconds
echo 'Average: ', intdiv(array_sum($times), count($times)), " ms\n";
foreach ([50, 95, 99] as $percent) {
    echo "p$percent: ", percentile($times, $percent), " ms\n";
}

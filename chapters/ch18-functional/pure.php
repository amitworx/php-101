<?php

declare(strict_types=1);

$log = [];

function totalImpure(array $prices): int
{
    global $log;
    $log[] = 'calculated';

    return array_sum($prices) + (date('N') === '7' ? 50 : 0);
}

function totalPure(array $prices, bool $isSunday): int
{
    return array_sum($prices) + ($isSunday ? 50 : 0);
}

echo totalPure([100, 200], isSunday: false), "\n";
echo totalPure([100, 200], isSunday: true), "\n";

<?php

declare(strict_types=1);

function average(int|float ...$numbers): float
{
    if ($numbers === []) {
        return 0.0;
    }

    return array_sum($numbers) / count($numbers);
}

echo average(4, 8), "\n";
echo average(10, 20, 30, 40), "\n";

$scores = [7, 9, 8];
echo average(...$scores), "\n";

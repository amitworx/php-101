<?php

declare(strict_types=1);

function average(array $numbers): float
{
    return array_sum($numbers) / count($numbers);
}

average([2, 4]); // every line has run, and nothing was checked

try {
    average([]);
} catch (DivisionByZeroError $problem) {
    echo 'And yet: ', $problem->getMessage(), "\n";
}

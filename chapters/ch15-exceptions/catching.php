<?php

declare(strict_types=1);

function withdraw(int $balance, int $amount): int
{
    if ($amount > $balance) {
        throw new RuntimeException("You asked for $amount, but there's only $balance.");
    }

    return $balance - $amount;
}

foreach ([200, 900, 100] as $amount) {
    try {
        $left = withdraw(500, $amount);
        echo "Done, $left left.\n";
    } catch (RuntimeException $problem) {
        echo 'Sorry. ', $problem->getMessage(), "\n";
    }
}

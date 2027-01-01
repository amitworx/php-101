<?php

declare(strict_types=1);

function withdraw(int $balance, int $amount): int
{
    if ($amount > $balance) {
        throw new RuntimeException("You asked for $amount, but there's only $balance.");
    }

    return $balance - $amount;
}

echo withdraw(500, 200), "\n";
echo withdraw(500, 900), "\n";
echo "We never get here.\n";

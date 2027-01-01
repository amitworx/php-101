<?php

declare(strict_types=1);

function discounted(int $price, int $percent): int
{
    return intdiv($price * (100 - $percent), 100);
}

echo discounted(5000, 20), "\n";
echo discounted(1999, 15), "\n";

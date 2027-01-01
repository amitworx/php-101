<?php

declare(strict_types=1);

function totalInPaise(int $pricePaise, int $quantity): int
{
    return $pricePaise * $quantity;
}

echo totalInPaise(4950, 3), "\n";
echo totalInPaise('4950', 3), "\n";

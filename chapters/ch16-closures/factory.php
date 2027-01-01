<?php

declare(strict_types=1);

function percentOff(int $percent): Closure
{
    return fn (int $price): int => intdiv($price * (100 - $percent), 100);
}

$member = percentOff(10);
$sale = percentOff(50);

echo $member(2000), "\n";
echo $sale(2000), "\n";
echo $sale($member(2000)), "\n";

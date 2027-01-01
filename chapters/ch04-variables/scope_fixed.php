<?php

function priceFor(int $price, int $discount): int
{
    return $price - $discount;
}

$today = 20;
echo priceFor(100, $today), "\n";

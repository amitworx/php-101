<?php

$discount = 20;

function priceFor(int $price): int
{
    return $price - $discount;
}

echo priceFor(100), "\n";

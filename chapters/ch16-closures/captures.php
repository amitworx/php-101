<?php

declare(strict_types=1);

$rate = 18;

$withTax = fn (int $price): int => $price + intdiv($price * $rate, 100);

$withTaxLong = function (int $price) use ($rate): int {
    return $price + intdiv($price * $rate, 100);
};

echo $withTax(1000), ' ', $withTaxLong(1000), "\n";

$rate = 28;
echo $withTax(1000), ' ', $withTaxLong(1000), "\n";

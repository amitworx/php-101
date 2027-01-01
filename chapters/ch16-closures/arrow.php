<?php

declare(strict_types=1);

$prices = [100, 250, 80];

$long = array_map(function (int $price): int {
    return $price * 2;
}, $prices);

$short = array_map(fn (int $price): int => $price * 2, $prices);

var_dump($long === $short);
echo implode(', ', $short), "\n";
